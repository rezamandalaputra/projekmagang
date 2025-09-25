@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-tachometer-alt"></i> Selamat Datang, Admin!</h2>
    </div>
    <div class="card-body">
        <p>Selamat Datang di dashboard admin. Di sini Anda dapat mengelola pengajuan cuti dari para pegawai.</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-inbox"></i> Daftar Pengajuan Cuti Masuk</h2>
    </div>
    <div class="card-body">
        <table class="history-table">
            <thead>
                <tr>
                    <th>Nama Pegawai</th>
                    <th>NIP</th>
                    <th>Jenis Cuti</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuanCuti as $cuti)
                <tr>
                    <td>{{ $cuti->user->nama }}</td>
                    <td>{{ $cuti->user->nip }}</td>
                    <td>{{ $cuti->jenis_cuti }}</td>
                    <td>{{ \Carbon\Carbon::parse($cuti->tanggal_pengajuan)->format('d F Y') }}</td>
                    <td>
                        @php
                        $statusClass = 'status-menunggu';
                        $statusText = 'Menunggu';
                        $statusIcon = '<i class="fa-solid fa-clock"></i>';

                        switch ($cuti->status) {
                        case 'disetujui':
                        $statusClass = 'status-disetujui';
                        $statusText = 'Disetujui';
                        $statusIcon = '<i class="fa-solid fa-check-circle"></i>';
                        break;
                        case 'ditolak':
                        $statusClass = 'status-ditolak';
                        $statusText = 'Ditolak';
                        $statusIcon = '<i class="fa-solid fa-times-circle"></i>';
                        break;
                        case 'ditangguhkan':
                        $statusClass = 'status-ditangguhkan';
                        $statusText = 'Ditangguhkan';
                        $statusIcon = '<i class="fa-solid fa-pause-circle"></i>';
                        break;
                        case 'dibatalkan':
                        case 'disesuaikan': // Anggap 'disesuaikan' juga sebagai pembatalan
                        $statusClass = 'status-ditolak'; // Menggunakan class merah
                        $statusText = 'Dibatalkan'; // Paksa teks menjadi "Dibatalkan"
                        $statusIcon = '<i class="fa-solid fa-ban"></i>';
                        break;
                        }
                        @endphp
                        <span class="status-badge {{ $statusClass }}">
                            {!! $statusIcon !!} {{ $statusText }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.dashboard.detail', $cuti) }}" class="btn-detail">Lihat Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada pengajuan cuti.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
.card-body p {
    font-size: 0.9rem;
}

.history-table {
    font-size: 0.875rem;
}

.history-table th,
.history-table td {
    padding: 8px 12px;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 10px;
    font-size: 0.8rem;
    border-radius: 12px;
    font-weight: 600;
    min-width: 110px;
    justify-content: center;
}

.status-badge i {
    margin-right: 4px;
    /* Memberi jarak antara ikon dan teks */
}

/* =================================== */

.status-disetujui {
    background-color: #d4edda;
    color: #155724;
}

.status-ditolak {
    background-color: #f8d7da;
    color: #721c24;
}

.status-menunggu {
    background-color: #fff3cd;
    color: #856404;
}

/* === DAN TAMBAHKAN KODE BARU DI SINI === */
.status-ditangguhkan {
    background-color: #ffe8cc;
    /* Latar belakang oranye muda */
    color: #995400;
    /* Teks oranye tua */
}

.status-dibatalkan {
    background-color: #e9ecef;
    /* Abu-abu */
    color: #495057;
}

.status-disesuaikan {
    background-color: #e0e7ff;
    /* Biru muda */
    color: #3730a3;
}

.btn-detail {
    background-color: #ce2626ff;
    color: white;
    padding: 4px 10px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 0.8rem;
}

.btn-detail:hover {
    background-color: #a81f1fff;
}
</style>
@endsection