<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabBlackoutDate extends Model
{
    use HasFactory;

    protected $table = 'lab_blackout_dates';

    protected $fillable = [
        'ruang_lab_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'jam_mulai',
        'jam_selesai',
        'keterangan',
        'is_active',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'is_active'       => 'boolean',
    ];

    public function ruangLab(): BelongsTo
    {
        return $this->belongsTo(RuangLab::class, 'ruang_lab_id');
    }
}

