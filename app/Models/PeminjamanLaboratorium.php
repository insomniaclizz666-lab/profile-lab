<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeminjamanLaboratorium extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_laboratorium';

    protected $fillable = [
        'kode_booking',
        'ruang_lab_id',
        'user_id',
        'nama_peminjam',
        'nim_nip',
        'email',
        'no_whatsapp',
        'prodi',
        'organisasi_kegiatan',
        'estimasi_peserta',
        'tanggal_peminjaman',
        'jam_mulai',
        'jam_selesai',
        'sesi_label',
        'keperluan',
        'file_surat_path',
        'status',
        'catatan_admin',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'tanggal_peminjaman' => 'date',
        'approved_at'        => 'datetime',
        'estimasi_peserta'   => 'integer',
    ];

    public function ruangLab(): BelongsTo
    {
        return $this->belongsTo(RuangLab::class, 'ruang_lab_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['Approved', 'Pending']);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'Approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'Pending');
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'Approved'  => ['label' => 'Disetujui', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
            'Pending'   => ['label' => 'Menunggu', 'class' => 'bg-amber-100 text-amber-800 border-amber-200'],
            'Rejected'  => ['label' => 'Ditolak', 'class' => 'bg-rose-100 text-rose-800 border-rose-200'],
            'Completed' => ['label' => 'Selesai', 'class' => 'bg-blue-100 text-blue-800 border-blue-200'],
            'Cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-slate-100 text-slate-800 border-slate-200'],
            default     => ['label' => $this->status, 'class' => 'bg-slate-100 text-slate-800 border-slate-200'],
        };
    }
}

