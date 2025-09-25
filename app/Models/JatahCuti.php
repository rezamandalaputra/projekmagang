<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JatahCuti extends Model
{
    use HasFactory;

    protected $table = 'jatah_cuti';

    protected $fillable = [
        'nip',
        'tahun',
        'jatah_cuti_tahunan', // Perbaikan: sesuai dengan schema database
        'sisa_cuti',
        'sisa_cuti_N1',
        'sisa_cuti_N2',
    ];

    // Casting untuk tipe data
    protected $casts = [
        'tahun' => 'integer',
        'jatah_cuti_tahunan' => 'integer',
        'sisa_cuti' => 'integer',
        'sisa_cuti_N1' => 'integer',
        'sisa_cuti_N2' => 'integer',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class, 'nip', 'nip');
    }

    // Scope untuk mendapatkan jatah cuti berdasarkan tahun
    public function scopeByTahun($query, $tahun)
    {
        return $query->where('tahun', $tahun);
    }

    // Scope untuk mendapatkan jatah cuti berdasarkan NIP
    public function scopeByNip($query, $nip)
    {
        return $query->where('nip', $nip);
    }

    // Accessor untuk mendapatkan total sisa cuti
    public function getTotalSisaCutiAttribute()
    {
        return $this->sisa_cuti + $this->sisa_cuti_N1 + $this->sisa_cuti_N2;
    }

    // Accessor untuk mendapatkan cuti yang sudah terpakai
    public function getCutiTerpakaiAttribute()
    {
        return $this->jatah_cuti_tahunan - $this->sisa_cuti;
    }

    // Method untuk mengecek apakah masih ada sisa cuti
    public function hasRemainingLeave()
    {
        return $this->total_sisa_cuti > 0;
    }

    // Method untuk mengecek apakah cuti mencukupi untuk pengajuan
    public function canTakeLeave($days)
    {
        return $this->total_sisa_cuti >= $days;
    }

    // Method untuk breakdown sisa cuti
    public function getLeaveBreakdown()
    {
        return [
            'tahun_berjalan' => $this->sisa_cuti,
            'tahun_sebelumnya_N1' => $this->sisa_cuti_N1,
            'tahun_sebelumnya_N2' => $this->sisa_cuti_N2,
            'total' => $this->total_sisa_cuti
        ];
    }

public function resetForNewYear($newYear)
{
    // Default jatah cuti baru = 12
    $jatahBaru = 12;
    $sisaBaru = 12;

    // Logika N1 = sisa cuti tahun berjalan + penangguhan
    $sisaN1 = $this->sisa_cuti; // tahun berjalan jadi N1

    // Tentukan N2
    $sisaN2 = 0;

    // Ambil data 2 tahun terakhir untuk cek apakah user ambil cuti
    $cutiDuaTahunTerakhir = \App\Models\Cuti::where('nip', $this->nip)
        ->whereBetween('tanggal_mulai', [($newYear - 2) . '-01-01', ($newYear - 1) . '-12-31'])
        ->exists();

    if (!$cutiDuaTahunTerakhir) {
        // Jika tidak pernah ambil cuti selama 2 tahun, N2 otomatis 6
        $sisaN2 = 6;
    }

    // Buat record baru jatah cuti tahun baru
    $newJatah = self::create([
        'nip' => $this->nip,
        'tahun' => $newYear,
        'jatah_cuti_tahunan' => $jatahBaru,
        'sisa_cuti' => $sisaBaru,
        'sisa_cuti_N1' => $sisaN1,
        'sisa_cuti_N2' => $sisaN2,
    ]);

    return $newJatah;
}

    // Static method untuk mendapatkan atau membuat jatah cuti
    public static function getOrCreateForYear($nip, $tahun)
    {
        return self::firstOrCreate(
            ['nip' => $nip, 'tahun' => $tahun],
            [
                'jatah_cuti_tahunan' => 12,
                'sisa_cuti' => 12,
                'sisa_cuti_N1' => 0,
                'sisa_cuti_N2' => 0,
            ]
        );
    }
}