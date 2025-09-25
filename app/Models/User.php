<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'user';
    protected $primaryKey = 'nip';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nip',
        'nama',
        'password',
        'role',
        'atasan_nip', // <-- Pastikan ini sudah Anda tambahkan sebelumnya
        'jabatan',
        'unit_kerja',
        'gol_ruang',
        'masa_kerja',
        'alamat',
        'no_telp',
    ];
    public static function jabatanOptions()
    {
        return [
        'KETUA' => 'A. KETUA',
        'HAKIM' => 'B. HAKIM',
        'SEKRETARIS' => 'C. SEKRETARIS',
        'PANITERA' => 'D. PANITERA',
        'PANITERA PENGGANTI' => 'E. PANITERA PENGGANTI',
        'JURU SITA' => 'F. JURU SITA',
        'PANMUD PIDANA' => 'G. PANMUD PIDANA',
        'PANMUD HUKUM' => 'H. PANMUD HUKUM',
        'PANMUD PERDATA' => 'I. PANMUD PERDATA',
        'JURU SITA PENGGANTI' => 'J. JURU SITA PENGGANTI',
        'ANALIS PERKARA PERADILAN' => 'K. ANALIS PERKARA PERADILAN',
        'DOKUMENTALIS HUKUM' => 'L. DOKUMENTALIS HUKUM',
        'KASUBAG KEPEGAWAIAN' => 'M. KASUBAG KEPEGAWAIAN',
        'KABAG UMUM' => 'N. KABAG UMUM',
        'BAG PTIP' => 'O. BAG PTIP',
        'PRANATA KOMPUTER AHLI PERTAMA' => 'P. PRANATA KOMPUTER AHLI PERTAMA',
        'OPERATOR - TEKNISI SARANA DAN PRASARANA' => 'Q. OPERATOR - TEKNISI SARANA DAN PRASARANA',
        'OPERATOR - PENATA LAYANAN OPERASIONAL' => 'R. OPERATOR - PENATA LAYANAN OPERASIONAL',
        'PENATA LAYANAN OPERASIONAL' => 'S. PENATA LAYANAN OPERASIONAL',
        'PENGOLAH DATA DAN INFORMASI' => 'T. PENGOLAH DATA DAN INFORMASI',
        'PENGELOLA PENANGANAN PERKARA' => 'U. PENGELOLA PENANGANAN PERKARA',
        'PENGADMINISTRASI PERKANTORAN' => 'V. PENGADMINISTRASI PERKANTORAN',

        ];
    }

    public static function golRuangOptions()
    {
        return [
            'Juru Muda - I/a',
            'Juru Muda Tingkat I - I/b',
            'Juru - I/c',
            'Juru Tingkat I - I/d',
            'Pengatur Muda - II/a',
            'Pengatur Muda Tingkat I - II/b',
            'Pengatur - II/c',
            'Pengatur Tingkat I - II/d',
            'Penata Muda - III/a',
            'Penata Muda Tingkat I - III/b',
            'Penata - III/c',
            'Penata Tingkat I - III/d',
            'Pembina - IV/a',
            'Pembina Tingkat I - IV/b',
            'Pembina Utama Muda - IV/c',
            'Pembina Utama Madya - IV/d',
            'Pembina Utama - IV/e',
        ];
    }

    protected $hidden = ['password'];

    // Relasi ke cuti
    public function cuti()
    {
        return $this->hasMany(Cuti::class, 'nip', 'nip');
    }

    // Relasi ke jatah cuti
    public function jatahCuti()
    {
        return $this->hasOne(JatahCuti::class, 'nip', 'nip');
    }

    // Relasi ke approval
    public function approvals()
    {
        return $this->hasMany(ApprovalCuti::class, 'nip_approver', 'nip');
    }
    public function atasan()
    {
        return $this->belongsTo(User::class, 'atasan_nip', 'nip');
    }

    /**
     * [TAMBAHKAN INI JUGA]
     * Relasi untuk mendapatkan semua bawahan dari seorang atasan.
     */
    public function bawahan()
    {
        return $this->hasMany(User::class, 'atasan_nip', 'nip');
    }
}