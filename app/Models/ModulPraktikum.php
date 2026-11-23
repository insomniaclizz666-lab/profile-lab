<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModulPraktikum extends Model
{
    protected $table = 'modul_praktikum';

    protected $fillable = [
        'mata_kuliah_id',
        'urutan',
        'judul',
        'slug',
        'file_path',
        'versi',
        'ringkasan',
        'is_published',
        'total_views',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_published' => 'boolean',
        'total_views'  => 'integer',
        'urutan'       => 'integer',
    ];

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliahPraktikum::class, 'mata_kuliah_id');
    }
}
