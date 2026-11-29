<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalRutinLab extends Model
{
    protected $table = 'jadwal_rutin_lab';

    protected $fillable = [
        'ruang_lab_id',
        'nama_jadwal',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'penanggung_jawab',
        'keterangan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function ruangLab()
    {
        return $this->belongsTo(RuangLab::class, 'ruang_lab_id');
    }
}
