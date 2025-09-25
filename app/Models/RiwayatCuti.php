<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RiwayatCuti extends Model
{
    use HasFactory;

    protected $table = 'riwayat_cuti';

    protected $fillable = [
        'cuti_id',
        'nip',
        'aksi',
        'keterangan',
        'tanggal_riwayat',
    ];

    // Relasi ke cuti
    public function cuti()
    {
        return $this->belongsTo(Cuti::class, 'cuti_id', 'id');
    }

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class, 'nip', 'nip');
    }
}
