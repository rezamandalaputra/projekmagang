<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cuti extends Model
{
    use HasFactory;

    protected $table = 'cuti';

    protected $fillable = [
        'nip',
        'tanggal_pengajuan',
        'tanggal_mulai',
        'tanggal_selesai',
        'lama_cuti',
        'jenis_cuti',
        'alasan',
        'alamat',
        'status',
        'uuid',
        'nomor_surat',
        'jatah_dikurangi',        // TAMBAHKAN INI
        'pengurangan_detail'  // TAMBAH INI
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class, 'nip', 'nip');
    }

    // Relasi ke approval
    public function approvals()
    {
        return $this->hasMany(ApprovalCuti::class, 'cuti_id', 'id');
    }

    public function approvalByLevel($level)
    {
        return $this->approval_cuti()->where('level', $level)->first();
    }

    // Relasi ke riwayat
    public function riwayat()
    {
        return $this->hasMany(RiwayatCuti::class, 'cuti_id', 'id');
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }

    public function getStatusPetugasAttribute()
    {
        return optional($this->approvalPetugas)->status_petugas;
    }

    protected static function booted()
    {
        static::creating(function ($cuti) {
            if (empty($cuti->uuid)) {
                $cuti->uuid = (string) Str::uuid();
            }
        });
    }

}