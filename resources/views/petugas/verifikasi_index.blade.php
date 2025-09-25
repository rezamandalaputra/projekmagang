@extends('layouts.petugas')

@section('title', 'Verifikasi Cuti')

@section('content')

{{-- Notifikasi (jika ada) --}}
@if (session('success'))
<div class="alert alert-success">
    <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
</div>
@endif

{{-- Daftar Pengajuan Cuti yang Perlu Diverifikasi --}}
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-hourglass-half"></i> Menunggu Verifikasi</h2>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Nama Pegawai</th>
                        <th>NIP</th>
                        <th>Jenis Cuti</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuanMenunggu as $cuti)
                    <tr>
                        <td>{{ $cuti->user->nama }}</td>
                        <td>{{ $cuti->user->nip }}</td>
                        <td>{{ $cuti->jenis_cuti }}</td>
                        <td>{{ \Carbon\Carbon::parse($cuti->tanggal_pengajuan)->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('petugas.verifikasi.tinjau', $cuti->id) }}" class="btn-detail-gray">
                                <i class="fa-solid fa-search"></i> Tinjau
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada pengajuan cuti yang perlu diverifikasi saat ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Riwayat Verifikasi Cuti --}}
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-check-circle"></i> Riwayat Verifikasi</h2>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Nama Pegawai</th>
                        <th>Jenis Cuti</th>
                        <th>Status</th>
                        <th>Tanggal Verifikasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatVerifikasi as $cuti)
                    <tr>
                        <td>{{ $cuti->user->nama }}</td>
                        <td>{{ $cuti->jenis_cuti }}</td>
                        <td>
                            @php
                            $approval = $cuti->approvals->where('level','petugas_cuti')->first();
                            @endphp
                            @if($approval && $approval->status == 'disetujui')
                            <span class="status-badge status-disetujui">Disetujui</span>
                            @elseif($approval && $approval->status == 'ditangguhkan')
                            <span class="status-badge status-ditangguhkan">Ditangguhkan</span>
                            @else
                            <span class="status-badge status-ditolak">Ditolak</span>
                            @endif
                        </td>
                        <td>{{ $approval ? \Carbon\Carbon::parse($approval->updated_at)->format('d M Y') : '-' }}</td>
                        <td>
                            <a href="{{ route('petugas.verifikasi.detail', $cuti->id) }}" class="btn-detail-gray">
                                <i class="fa-solid fa-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada riwayat verifikasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.card {
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
}

.card-header {
    padding: 0.75rem;
    border-bottom: 1px solid #eee;
}

.card-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.card-body {
    padding: 0.75rem;
}

.table-responsive {
    overflow-x: auto;
}

.history-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.85rem;
}

.history-table th,
.history-table td {
    border: 1px solid #dee2e6;
    padding: 0.55rem;
    text-align: left;
    vertical-align: middle;
}

.history-table th {
    background-color: #fee2e2;
    font-weight: 600;
}

.btn-detail-gray {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    background-color: #6c757d;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: 500;
    transition: background-color 0.3s ease;
    border: none;
}

.btn-detail-gray:hover {
    background-color: #5a6268;
}

.status-badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    text-align: center;
    display: inline-block;
    min-width: 70px;
}

.status-disetujui {
    background-color: #d4edda;
    color: #155724;
}

.status-ditolak {
    background-color: #f8d7da;
    color: #721c24;
}

.status-ditangguhkan {
    background-color: #fff3cd;
    color: #856404;
}

.alert {
    padding: 0.75rem 1.25rem;
    margin-bottom: 1rem;
    border: 1px solid transparent;
    border-radius: 0.25rem;
}

.alert-success {
    color: #155724;
    background-color: #d4edda;
    border-color: #c3e6cb;
}
</style>
@endsection