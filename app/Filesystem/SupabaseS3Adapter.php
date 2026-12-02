<?php

declare(strict_types=1);

namespace App\Filesystem;

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\StreamWrapper;
use League\Flysystem\Config;
use League\Flysystem\DirectoryAttributes;
use League\Flysystem\FileAttributes;
use League\Flysystem\FilesystemAdapter;
use League\Flysystem\UnableToCheckDirectoryExistence;
use League\Flysystem\UnableToCheckFileExistence;
use League\Flysystem\UnableToCopyFile;
use League\Flysystem\UnableToDeleteDirectory;
use League\Flysystem\UnableToDeleteFile;
use League\Flysystem\UnableToMoveFile;
use League\Flysystem\UnableToReadFile;
use League\Flysystem\UnableToRetrieveMetadata;
use League\Flysystem\UnableToWriteFile;
use League\Flysystem\Visibility;
use League\MimeTypeDetection\FinfoMimeTypeDetector;
use Throwable;

/**
 * Lightweight S3-compatible Flysystem adapter for Supabase Storage using Guzzle and AWS SigV4.
 */
class SupabaseS3Adapter implements FilesystemAdapter
{
    private Client $client;
    private string $key;
    private string $secret;
    private string $region;
    private string $bucket;
    private string $endpoint;
    private ?string $publicUrl;
    private string $root;
    private string $defaultVisibility;
    private FinfoMimeTypeDetector $mimeDetector;

    public function __construct(
        string $key,
        string $secret,
        string $region,
        string $bucket,
        string $endpoint,
        ?string $publicUrl = null,
        string $root = '',
        string $defaultVisibility = Visibility::PUBLIC,
        ?Client $client = null,
    ) {
        $this->key = $key;
        $this->secret = $secret;
        $this->region = $region !== '' ? $region : 'ap-southeast-1';
        $this->bucket = $bucket;
        $this->endpoint = rtrim($endpoint, '/');
        $this->publicUrl = $publicUrl ? rtrim($publicUrl, '/') : null;
        $this->root = trim($root, '/');
        $this->defaultVisibility = $defaultVisibility;
        $this->client = $client ?? new Client(['http_errors' => false, 'timeout' => 30]);
        $this->mimeDetector = new FinfoMimeTypeDetector();
    }

    public function fileExists(string $path): bool
    {
        try {
            $response = $this->sendObjectRequest('HEAD', $this->prefixPath($path));
            $status = $response->getStatusCode();

            if ($status >= 200 && $status < 300) {
                return true;
            }
            if ($status === 404) {
                return false;
            }

            throw new \RuntimeException("Unexpected HTTP {$status} checking file existence.");
        } catch (Throwable $e) {
            throw UnableToCheckFileExistence::forLocation($path, $e);
        }
    }

    public function directoryExists(string $path): bool
    {
        try {
            $prefix = $this->prefixPath($path);
            if ($prefix !== '') {
                $prefix = rtrim($prefix, '/') . '/';
            }

            $response = $this->sendBucketRequest('GET', [
                'list-type' => '2',
                'max-keys'  => '1',
                'prefix'    => $prefix,
            ]);

            if ($response->getStatusCode() >= 400) {
                throw new \RuntimeException("Unexpected HTTP {$response->getStatusCode()} listing prefix.");
            }

            $xml = @simplexml_load_string((string) $response->getBody());
            if ($xml === false) {
                return false;
            }

            return count($xml->Contents ?? []) > 0 || count($xml->CommonPrefixes ?? []) > 0;
        } catch (Throwable $e) {
            throw UnableToCheckDirectoryExistence::forLocation($path, $e);
        }
    }

    public function write(string $path, string $contents, Config $config): void
    {
        try {
            $objectKey = $this->prefixPath($path);
            $mime = $config->get('mimetype')
                ?: $this->mimeDetector->detectMimeType($objectKey, $contents)
                ?: 'application/octet-stream';

            $response = $this->sendObjectRequest('PUT', $objectKey, [
                'content-type' => $mime,
            ], $contents);

            if ($response->getStatusCode() >= 400) {
                throw new \RuntimeException("HTTP {$response->getStatusCode()}: {$response->getBody()}");
            }
        } catch (Throwable $e) {
            throw UnableToWriteFile::atLocation($path, $e->getMessage(), $e);
        }
    }

    public function writeStream(string $path, $contents, Config $config): void
    {
        if (! is_resource($contents)) {
            throw UnableToWriteFile::atLocation($path, 'Invalid stream resource.');
        }

        $data = stream_get_contents($contents);
        if ($data === false) {
            throw UnableToWriteFile::atLocation($path, 'Unable to read upload stream.');
        }

        $this->write($path, $data, $config);
    }

    public function read(string $path): string
    {
        try {
            $response = $this->sendObjectRequest('GET', $this->prefixPath($path));
            if ($response->getStatusCode() >= 400) {
                throw new \RuntimeException("HTTP {$response->getStatusCode()}");
            }

            return (string) $response->getBody();
        } catch (Throwable $e) {
            throw UnableToReadFile::fromLocation($path, $e->getMessage(), $e);
        }
    }

    public function readStream(string $path)
    {
        try {
            $response = $this->sendObjectRequest('GET', $this->prefixPath($path), [], '', ['stream' => true]);
            if ($response->getStatusCode() >= 400) {
                throw new \RuntimeException("HTTP {$response->getStatusCode()}");
            }

            return StreamWrapper::getResource($response->getBody());
        } catch (Throwable $e) {
            throw UnableToReadFile::fromLocation($path, $e->getMessage(), $e);
        }
    }

    public function delete(string $path): void
    {
        try {
            $response = $this->sendObjectRequest('DELETE', $this->prefixPath($path));
            $status = $response->getStatusCode();

            if ($status >= 400 && $status !== 404) {
                throw new \RuntimeException("HTTP {$status}: {$response->getBody()}");
            }
        } catch (Throwable $e) {
            throw UnableToDeleteFile::atLocation($path, $e->getMessage(), $e);
        }
    }

    public function deleteDirectory(string $path): void
    {
        try {
            foreach ($this->listContents($path, true) as $item) {
                if ($item instanceof FileAttributes) {
                    $this->delete($item->path());
                }
            }
        } catch (Throwable $e) {
            throw UnableToDeleteDirectory::atLocation($path, $e->getMessage(), $e);
        }
    }

    public function createDirectory(string $path, Config $config): void
    {
        // S3 buckets use virtual prefixes; no explicit directory object is required.
    }

    public function setVisibility(string $path, string $visibility): void
    {
        // Bucket access policy in Supabase Storage governs object visibility.
    }

    public function visibility(string $path): FileAttributes
    {
        return new FileAttributes($path, null, $this->defaultVisibility);
    }

    public function mimeType(string $path): FileAttributes
    {
        return $this->fetchMetadata($path, 'mimeType');
    }

    public function lastModified(string $path): FileAttributes
    {
        return $this->fetchMetadata($path, 'lastModified');
    }

    public function fileSize(string $path): FileAttributes
    {
        return $this->fetchMetadata($path, 'fileSize');
    }

    public function listContents(string $path, bool $deep): iterable
    {
        $prefix = $this->prefixPath($path);
        if ($prefix !== '') {
            $prefix = rtrim($prefix, '/') . '/';
        }

        $continuationToken = null;

        do {
            $query = [
                'list-type' => '2',
                'prefix'    => $prefix,
            ];
            if (! $deep) {
                $query['delimiter'] = '/';
            }
            if ($continuationToken !== null) {
                $query['continuation-token'] = $continuationToken;
            }

            $response = $this->sendBucketRequest('GET', $query);
            if ($response->getStatusCode() >= 400) {
                return;
            }

            $xml = @simplexml_load_string((string) $response->getBody());
            if ($xml === false) {
                return;
            }

            foreach ($xml->Contents ?? [] as $content) {
                $key = (string) $content->Key;
                if ($key === '' || str_ends_with($key, '/')) {
                    continue;
                }
                yield new FileAttributes(
                    $this->stripPrefix($key),
                    isset($content->Size) ? (int) $content->Size : null,
                    $this->defaultVisibility,
                    isset($content->LastModified) ? strtotime((string) $content->LastModified) ?: null : null
                );
            }

            foreach ($xml->CommonPrefixes ?? [] as $commonPrefix) {
                $dirKey = rtrim((string) $commonPrefix->Prefix, '/');
                if ($dirKey !== '') {
                    yield new DirectoryAttributes($this->stripPrefix($dirKey));
                }
            }

            $isTruncated = strtolower((string) ($xml->IsTruncated ?? 'false')) === 'true';
            $continuationToken = $isTruncated ? (string) ($xml->NextContinuationToken ?? '') : null;
        } while ($continuationToken !== null && $continuationToken !== '');
    }

    public function move(string $source, string $destination, Config $config): void
    {
        try {
            $this->copy($source, $destination, $config);
            $this->delete($source);
        } catch (Throwable $e) {
            throw UnableToMoveFile::fromLocationTo($source, $destination, $e);
        }
    }

    public function copy(string $source, string $destination, Config $config): void
    {
        try {
            $sourceKey = $this->prefixPath($source);
            $encodedSource = '/' . rawurlencode($this->bucket) . '/' . $this->encodeKey($sourceKey);

            $response = $this->sendObjectRequest('PUT', $this->prefixPath($destination), [
                'x-amz-copy-source' => $encodedSource,
            ]);

            if ($response->getStatusCode() >= 400) {
                throw new \RuntimeException("HTTP {$response->getStatusCode()}: {$response->getBody()}");
            }
        } catch (Throwable $e) {
            throw UnableToCopyFile::fromLocationTo($source, $destination, $e);
        }
    }

    public function getUrl(string $path): string
    {
        $key = $this->encodeKey($this->prefixPath($path));

        if ($this->publicUrl) {
            return $this->publicUrl . '/' . $key;
        }

        return $this->endpoint . '/' . rawurlencode($this->bucket) . '/' . $key;
    }

    /**
     * Build an AWS SigV4 signed request for testing or execution.
     *
     * @return array{url: string, headers: array<string, string>}
     */
    public function signRequest(
        string $method,
        string $uriPath,
        array $query = [],
        array $extraHeaders = [],
        string $payload = '',
        ?string $amzDate = null,
    ): array {
        $parsed = parse_url($this->endpoint);
        $scheme = $parsed['scheme'] ?? 'https';
        $host = $parsed['host'] ?? '';
        $port = isset($parsed['port']) ? ':' . $parsed['port'] : '';
        $hostHeader = $host . $port;

        $amzDate ??= gmdate('Ymd\THis\Z');
        $dateStamp = substr($amzDate, 0, 8);
        $payloadHash = hash('sha256', $payload);

        $headers = [
            'host'                 => $hostHeader,
            'x-amz-content-sha256' => $payloadHash,
            'x-amz-date'           => $amzDate,
        ];
        foreach ($extraHeaders as $name => $value) {
            $headers[strtolower($name)] = trim((string) $value);
        }
        ksort($headers);

        $canonicalHeaders = '';
        $signedHeaderNames = [];
        foreach ($headers as $name => $value) {
            $canonicalHeaders .= $name . ':' . preg_replace('/\s+/', ' ', $value) . "\n";
            $signedHeaderNames[] = $name;
        }
        $signedHeaders = implode(';', $signedHeaderNames);

        ksort($query);
        $queryPairs = [];
        foreach ($query as $k => $v) {
            $queryPairs[] = rawurlencode((string) $k) . '=' . rawurlencode((string) $v);
        }
        $canonicalQuery = implode('&', $queryPairs);

        $canonicalRequest = implode("\n", [
            strtoupper($method),
            $uriPath,
            $canonicalQuery,
            $canonicalHeaders,
            $signedHeaders,
            $payloadHash,
        ]);

        $scope = "{$dateStamp}/{$this->region}/s3/aws4_request";
        $stringToSign = "AWS4-HMAC-SHA256\n{$amzDate}\n{$scope}\n" . hash('sha256', $canonicalRequest);

        $kDate = hash_hmac('sha256', $dateStamp, 'AWS4' . $this->secret, true);
        $kRegion = hash_hmac('sha256', $this->region, $kDate, true);
        $kService = hash_hmac('sha256', 's3', $kRegion, true);
        $kSigning = hash_hmac('sha256', 'aws4_request', $kService, true);
        $signature = hash_hmac('sha256', $stringToSign, $kSigning);

        $headers['authorization'] = "AWS4-HMAC-SHA256 Credential={$this->key}/{$scope}, SignedHeaders={$signedHeaders}, Signature={$signature}";
        unset($headers['host']);

        $url = "{$scheme}://{$hostHeader}{$uriPath}" . ($canonicalQuery !== '' ? "?{$canonicalQuery}" : '');

        return [
            'url'     => $url,
            'headers' => $headers,
        ];
    }

    private function sendObjectRequest(
        string $method,
        string $objectKey,
        array $extraHeaders = [],
        string $payload = '',
        array $clientOptions = [],
    ) {
        $basePath = rtrim((string) (parse_url($this->endpoint, PHP_URL_PATH) ?? ''), '/');
        $uriPath = $basePath . '/' . rawurlencode($this->bucket) . '/' . $this->encodeKey($objectKey);
        $signed = $this->signRequest($method, $uriPath, [], $extraHeaders, $payload);

        $options = array_merge($clientOptions, [
            'headers' => $signed['headers'],
        ]);
        if ($payload !== '') {
            $options['body'] = $payload;
        }

        return $this->client->request($method, $signed['url'], $options);
    }

    private function sendBucketRequest(string $method, array $query = [])
    {
        $basePath = rtrim((string) (parse_url($this->endpoint, PHP_URL_PATH) ?? ''), '/');
        $uriPath = $basePath . '/' . rawurlencode($this->bucket);
        $signed = $this->signRequest($method, $uriPath, $query);

        return $this->client->request($method, $signed['url'], [
            'headers' => $signed['headers'],
        ]);
    }

    private function fetchMetadata(string $path, string $type): FileAttributes
    {
        try {
            $response = $this->sendObjectRequest('HEAD', $this->prefixPath($path));
            if ($response->getStatusCode() >= 400) {
                throw new \RuntimeException("HTTP {$response->getStatusCode()}");
            }

            $size = $response->hasHeader('Content-Length')
                ? (int) $response->getHeaderLine('Content-Length')
                : null;
            $lastModified = $response->hasHeader('Last-Modified')
                ? (strtotime($response->getHeaderLine('Last-Modified')) ?: null)
                : null;
            $mime = $response->hasHeader('Content-Type')
                ? trim(explode(';', $response->getHeaderLine('Content-Type'))[0])
                : null;

            return new FileAttributes($path, $size, $this->defaultVisibility, $lastModified, $mime);
        } catch (Throwable $e) {
            throw UnableToRetrieveMetadata::{$type}($path, $e->getMessage(), $e);
        }
    }

    private function prefixPath(string $path): string
    {
        $clean = ltrim($path, '/');

        return $this->root !== '' ? ($clean !== '' ? $this->root . '/' . $clean : $this->root) : $clean;
    }

    private function stripPrefix(string $key): string
    {
        if ($this->root !== '' && str_starts_with($key, $this->root . '/')) {
            return substr($key, strlen($this->root) + 1);
        }

        return ltrim($key, '/');
    }

    private function encodeKey(string $key): string
    {
        return implode('/', array_map('rawurlencode', explode('/', ltrim($key, '/'))));
    }
}
