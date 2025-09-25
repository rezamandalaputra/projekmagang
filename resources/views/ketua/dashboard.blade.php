@extends('layouts.app')

@section('title', 'Dashboard ketua')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">
            <i class="fa-solid fa-tachometer-alt"></i>
            Selamat Datang, {{ Auth::user()->nama }}!
        </h2>
    </div>
    <div class="card-body">
        <p>
            <strong>Ketua Pengadilan Negeri Sidoarjo</strong>.
            Melalui halaman ini, Anda dapat memantau, meninjau, dan mengelola seluruh pengajuan cuti pegawai
            di Pengadilan Negeri Sidoarjo.
        </p>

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
                    @php
                    $statusClass = 'status-menunggu';
                    $statusText = 'Menunggu';
                    $statusIcon = '<i class="fa-solid fa-clock"></i>';

                    switch ($cuti->status) {
                    case 'disetujui':
                    $statusClass = 'status-disetujui'; $statusText = 'Disetujui';
                    $statusIcon = '<i class="fa-solid fa-check-circle"></i>'; break;
                    case 'ditolak':
                    $statusClass = 'status-ditolak'; $statusText = 'Ditolak';
                    $statusIcon = '<i class="fa-solid fa-times-circle"></i>'; break;
                    case 'ditangguhkan':
                    $statusClass = 'status-ditangguhkan'; $statusText = 'Ditangguhkan';
                    $statusIcon = '<i class="fa-solid fa-pause-circle"></i>'; break;
                    case 'dibatalkan':
                    case 'disesuaikan':
                    $statusClass = 'status-ditolak'; $statusText = 'Dibatalkan';
                    $statusIcon = '<i class="fa-solid fa-ban"></i>'; break;
                    }
                    @endphp
                    <span class="status-badge {{ $statusClass }}">
                        {!! $statusIcon !!} {{ $statusText }}
                    </span>
                    </td>
                    <td>
                        <a href="{{ route('dashboard.detailindex', $cuti) }}" class="btn-detail">Lihat Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Belum ada pengajuan cuti.</td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>
</div>

<style>
.main-content {
    padding: 15px 10px;
    max-width: 1200px;
    margin: 0 auto;
}

.card-body p {
    font-size: 0.9rem;
}

.card-header {
    display: flex;
    background-color: #ffffff;
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    border-bottom: 1px solid #eee;
}

.table-wrapper {
    overflow-x: auto;
}

.history-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.history-table th {
    background-color: #fee2e2;
    color: #111;
    text-align: center;
    border: 1px solid #ddd;
    padding: 10px;
}

.history-table td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 5px 12px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 500;
    line-height: 1;
    min-width: 100px;
}

.status-badge i {
    margin-right: 6px;
}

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

.status-ditangguhkan {
    background-color: #ffe8cc;
    color: #995404;
}

.status-dibatalkan {
    background-color: #e9ecef;
    color: #495057;
}

.status-disesuaikan {
    background-color: #e0e7ff;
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