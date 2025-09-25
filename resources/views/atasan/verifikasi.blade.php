@extends('layouts.atasan')

@section('title', 'Verifikasi Cuti')

@section('content')
{{-- Tambahkan library SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- Daftar Pengajuan Cuti yang Perlu Diverifikasi --}}
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-hourglass-half"></i> Menunggu Verifikasi Anda</h2>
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
                        <td>{{ $cuti->user->nama ?? 'User tidak ditemukan' }}</td>
                        <td>{{ $cuti->user->nip ?? '-' }}</td>
                        <td>{{ $cuti->jenis_cuti }}</td>
                        <td>{{ \Carbon\Carbon::parse($cuti->tanggal_pengajuan)->format('d M Y') }}</td>
                        <td>
                            {{-- [PERBAIKAN] Mengirimkan $cuti (yang akan diambil UUID-nya), bukan $cuti->id --}}
                            <a href="{{ route('atasan.tinjau.cuti', $cuti) }}" class="btn-detail-gray">
                                <i class="fa-solid fa-search"></i> Tinjau
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Tidak ada pengajuan cuti yang perlu diverifikasi saat ini.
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
        <h2 class="card-title"><i class="fa-solid fa-check-circle"></i> Riwayat Verifikasi Cuti</h2>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Nama Pegawai</th>
                        <th>Tanggal Verifikasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatVerifikasi as $cuti)
                    <tr>
                        @php
                        $approval = $cuti->approvals->where('level', 'atasan')->first();
                        @endphp
                        <td>{{ $cuti->user->nama ?? 'User tidak ditemukan' }}</td>
                        <td>{{ $approval ? \Carbon\Carbon::parse($approval->updated_at)->format('d M Y') : '-' }}</td>
                        <td>
                            @if($approval && $approval->status == 'disetujui')
                            <span class="status-badge status-disetujui">Disetujui</span>
                            @elseif($approval && $approval->status == 'ditangguhkan')
                            <span class="status-badge status-ditangguhkan">Ditangguhkan</span>
                            @else
                            <span class="status-badge status-ditolak">Ditolak</span>
                            @endif
                        </td>
                        <td>
                            {{-- [PERBAIKAN] Mengirimkan $cuti->id karena route detail verifikasi menggunakan ID --}}
                            <a href="{{ route('atasan.verifikasi.detail', $cuti->id) }}" class="btn-detail-gray">
                                <i class="fa-solid fa-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada riwayat verifikasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.btn-detail-gray {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    background-color: #6c757d;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 500;
    transition: background-color 0.3s ease;
    border: none;
}

.btn-detail-gray:hover {
    background-color: #5a6268;
    color: white;
}

.btn-detail-gray i {
    font-size: 11px;
}

.status-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: 600;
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

/* ... (style lain dari file asli) ... */
</style>

{{-- NOTIFIKASI --}}
@if (session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session("success") }}',
        showConfirmButton: false,
        timer: 3000,
        position: 'top-end',
        toast: true,
        background: '#d4edda',
        color: '#155724'
    });
});
</script>
@endif

@if (session('error'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'error',
        title: 'Terjadi Kesalahan!',
        text: '{{ session("error") }}',
        showConfirmButton: false,
        timer: 3000,
        position: 'top-end',
        toast: true
    });
});
</script>
@endif
@endsection