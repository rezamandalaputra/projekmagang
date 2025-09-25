<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovalCuti extends Model
{
    use HasFactory;

    protected $table = 'approval_cuti';

    protected $fillable = [
        'cuti_id',
        'nip_approver',
        'level',
        'status',
        'catatan',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    public function getStatusLabelAttribute()
{
    return ucfirst($this->status); // dari "disetujui" jadi "Disetujui"
}

    // Relasi ke cuti
    public function cuti()
    {
        return $this->belongsTo(Cuti::class, 'cuti_id', 'id');
    }

    // Relasi ke user (approver)
    public function approver()
    {
        return $this->belongsTo(User::class, 'nip_approver', 'nip');
    }

    // Scope untuk mendapatkan approval berdasarkan level
    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    // Scope untuk mendapatkan approval yang pending
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Scope untuk mendapatkan approval yang sudah diproses
    public function scopeProcessed($query)
    {
        return $query->whereIn('status', ['disetujui', 'ditolak']);
    }
}
