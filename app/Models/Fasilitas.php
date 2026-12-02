<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';
    protected $fillable = [
        'judul',
        'slug',
        'deskripsi_singkat',
        'deskripsi_lengkap',
        'foto_path',
        'kategori',
        'sasaran',
        'cakupan',
        'status_ketersediaan',
        'bisa_dipinjam',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'cakupan' => 'array',
        'bisa_dipinjam' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'fasilitas_id');
    }
}
