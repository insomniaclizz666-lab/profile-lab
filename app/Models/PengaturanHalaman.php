<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanHalaman extends Model
{
    protected $table = 'pengaturan_halaman';

    protected $fillable = [
        'page_key',
        'hero_image_path',
        'hero_title',
        'hero_subtitle',
        'hero_badge_text',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Helper untuk mengambil data banner berdasarkan page_key
     */
    public static function getBanner(string $pageKey, array $default = []): ?self
    {
        return self::where('page_key', $pageKey)->first() ?? (new self($default));
    }
}

