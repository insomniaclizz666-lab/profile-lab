<?php

namespace App\Http\Controllers;

use App\Models\MataKuliahPraktikum;
use App\Models\ModulPraktikum;
use App\Models\PengaturanHalaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class ModulPraktikumController extends Controller
{
    /**
     * Menampilkan katalog halaman modul praktikum:
     * - Large Hero Banner Dinamis
     * - Level 1: Grid Card Mata Kuliah Praktikum
     */
    public function index(Request $request): View
    {
        // 1. Ambil data banner hero modul dari database atau default
        $banner = PengaturanHalaman::where('page_key', 'modul_praktikum_hero')->first();
        if (!$banner) {
            $banner = (object) [
                'hero_image_path' => 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1920&q=80',
                'hero_title'      => 'Modul Praktikum & Panduan Riset Terpadu',
                'hero_subtitle'   => 'Eksplorasi silabus, materi ajar, dan petunjuk praktikum resmi Laboratorium Sistem Informasi UTM per mata kuliah.',
                'hero_badge_text' => '15+ Praktikum Aktif',
            ];
        }

        // 2. Ambil seluruh data mata kuliah praktikum beserta relasi ruang lab dan modul aktifnya
        $mataKuliahQuery = MataKuliahPraktikum::with([
            'ruangLab',
            'modul' => function ($q) {
                $q->where('is_published', true)->orderBy('urutan')->orderBy('id');
            }
        ]);

        // Filter semester jika dipilih
        if ($request->filled('semester') && $request->semester !== 'all') {
            $mataKuliahQuery->where('semester', $request->semester);
        }

        // Filter pencarian jika ada
        if ($request->filled('q')) {
            $keyword = $request->q;
            $mataKuliahQuery->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                  ->orWhere('dosen_pengampu', 'like', "%{$keyword}%");
            });
        }

        $mataKuliahList = $mataKuliahQuery->orderBy('semester')->orderBy('nama')->get();

        // 3. Statistik modul & mata kuliah
        $totalMataKuliah = MataKuliahPraktikum::count();
        $totalModul      = ModulPraktikum::where('is_published', true)->count();
        $availableSemesters = MataKuliahPraktikum::distinct()->orderBy('semester')->pluck('semester');

        return view('pages.modul-praktikum', compact(
            'banner',
            'mataKuliahList',
            'totalMataKuliah',
            'totalModul',
            'availableSemesters'
        ));
    }

    /**
     * Level 2 API: Mengambil daftar modul yang terkait dengan mata kuliah tertentu.
     */
    public function getModulByMataKuliah(MataKuliahPraktikum $mataKuliah): JsonResponse
    {
        $modul = $mataKuliah->modul()
            ->where('is_published', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get(['id', 'mata_kuliah_id', 'urutan', 'judul', 'versi', 'ringkasan', 'published_at', 'total_views']);

        return response()->json([
            'success'     => true,
            'mata_kuliah' => [
                'id'             => $mataKuliah->id,
                'nama'           => $mataKuliah->nama,
                'semester'       => $mataKuliah->semester,
                'sks'            => $mataKuliah->sks,
                'ruang_lab'      => $mataKuliah->ruangLab?->nama_ruang ?? 'Lab Sistem Informasi',
                'lokasi'         => $mataKuliah->ruangLab?->lokasi ?? 'Gedung RKB C',
                'dosen_pengampu' => $mataKuliah->dosen_pengampu ?? 'Tim Dosen SI',
                'deskripsi'      => $mataKuliah->deskripsi ?? 'Praktikum terpadu untuk penguatan kompetensi teknis dan riset mahasiswa.',
            ],
            'modul'       => $modul,
        ]);
    }

    /**
     * Level 3: Secure PDF Streaming Controller (Zero-Download Guarantee)
     * Mengalirkan binary file PDF ke PDF.js canvas tanpa header attachment.
     */
    public function streamSecure(ModulPraktikum $modul): StreamedResponse
    {
        // Periksa apakah file berada di disk private/local atau legacy public
        $disk = 'local';
        if (!Storage::disk('local')->exists($modul->file_path)) {
            if (Storage::disk('public')->exists($modul->file_path)) {
                $disk = 'public';
            } else {
                abort(404, 'Berkas dokumen modul tidak ditemukan di penyimpanan server.');
            }
        }

        // Catat metrik jumlah pembaca
        $modul->increment('total_views');

        $storageDisk = Storage::disk($disk);
        $filePath    = $modul->file_path;

        return response()->stream(function () use ($storageDisk, $filePath) {
            $stream = $storageDisk->readStream($filePath);
            fpassthru($stream);
            if (is_resource($stream)) {
                fclose($stream);
            }
        }, 200, [
            'Content-Type'              => 'application/pdf',
            'Content-Disposition'       => 'inline; filename="modul-praktikum.pdf"',
            'Cache-Control'             => 'private, no-store, no-cache, must-revalidate, max-age=0',
            'Pragma'                    => 'no-cache',
            'X-Content-Type-Options'    => 'nosniff',
            'X-Frame-Options'           => 'SAMEORIGIN',
        ]);
    }
}

