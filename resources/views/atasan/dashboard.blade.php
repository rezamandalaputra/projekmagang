@extends('layouts.atasan')

@section('title', 'Dashboard Atasan')

@section('content')

{{-- Card Profil Atasan --}}
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-user-tie"></i> Profil Saya</h2>
        <a href="{{ route('atasan.profil.edit') }}" class="btn-edit-outline" title="Edit Profil">
            <i class="fa-solid fa-user-pen"></i> Edit
        </a>
    </div>
    <div class="card-body" style="padding: 2rem;">
        <div class="profile-grid">
            <div class="profile-row">
                <div class="profile-label">Nama Lengkap</div>
                <div class="profile-value">{{ $user->nama }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">NIP</div>
                <div class="profile-value">{{ $user->nip }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">Pangkat dan Gol/Ruang</div>
                <div class="profile-value">{{ $user->gol_ruang ?? '-' }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">Jabatan</div>
                <div class="profile-value">{{ $user->jabatan ?? '-' }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">Masa Kerja</div>
                <div class="profile-value">{{ $user->masa_kerja ? $user->masa_kerja . ' Tahun' : '-' }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">No. Telepon</div>
                <div class="profile-value">{{ $user->no_telp ?? '-' }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">Alamat</div>
                <div class="profile-value">{{ $user->alamat ?? '-' }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Card Informasi Cuti --}}
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-calendar-alt"></i> Informasi Cuti Anda</h2>
        <a href="{{ route('atasan.cuti.create') }}" class="btn-ajukan-cuti" title="Ajukan Cuti Baru">
            <i class="fa-solid fa-plus"></i> Ajukan Cuti Baru
        </a>
    </div>
    <div class="card-body">
        <div class="leave-info-grid">
            <div class="leave-info-item">
                <h3>{{ $jatahCuti['sisa_cuti'] }}</h3>
                <p>Sisa Cuti Tahun ini</p>
            </div>
            <div class="leave-info-item">
                <h3>{{ $jatahCuti['sisa_cuti_N1'] }}</h3>
                <p>Sisa Cuti N-1</p>
            </div>
            <div class="leave-info-item">
                <h3>{{ $jatahCuti['sisa_cuti_N2'] }}</h3>
                <p>Sisa Cuti N-2</p>
            </div>
        </div>
    </div>
</div>

{{-- Card Riwayat Pengajuan Cuti --}}
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-history"></i> Riwayat Pengajuan Cuti Anda</h2>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="history-table pengajuan-cuti">
                <thead>
                    <tr>
                        <th>Jenis Cuti</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Periode Cuti</th>
                        <th>Lama Cuti</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatCuti as $cuti)
                    <tr>
                        <td>{{ $cuti->jenis_cuti }}</td>
                        <td>{{ \Carbon\Carbon::parse($cuti->tanggal_pengajuan)->format('d M Y') }}</td>
                        <td>
                            {{-- [FIXED] Mengisi data periode cuti --}}
                            @if(isset($cuti->tanggal_mulai) && isset($cuti->tanggal_selesai))
                            {{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d M') }} -
                            {{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d M Y') }}
                            @else
                            -
                            @endif
                        </td>
                        <td>
                            {{-- [FIXED] Mengisi data lama cuti --}}
                            @if(isset($cuti->tanggal_mulai) && isset($cuti->tanggal_selesai))
                            {{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->diffInDays($cuti->tanggal_selesai) + 1 }}
                            Hari
                            @else
                            -
                            @endif
                        </td>
                        <td>
                            @php
                            $statusClass = 'status-menunggu';
                            $statusText = $cuti->status_display;
                            $statusIcon = 'fa-solid fa-clock';

                            switch ($cuti->status) {
                            case 'disetujui':
                            $statusClass = 'status-disetujui';
                            $statusIcon = 'fa-solid fa-check-circle';
                            break;
                            case 'ditolak':
                            $statusClass = 'status-ditolak';
                            $statusIcon = 'fa-solid fa-times-circle';
                            break;
                            case 'ditangguhkan':
                            $statusClass = 'status-ditangguhkan';
                            $statusIcon = 'fa-solid fa-pause-circle';
                            break;
                            case 'dibatalkan':
                            case 'disesuaikan':
                            $statusClass = 'status-ditolak';
                            $statusText = 'Dibatalkan';
                            $statusIcon = 'fa-solid fa-ban';
                            break;
                            }
                            @endphp
                            <span class="status-badge {{ $statusClass }}">
                                <i class="{{ $statusIcon }}"></i> {{ $statusText }}
                            </span>
                        </td>
                        <td>
                            {{-- [FIXED] Memperbaiki struktur div untuk tombol aksi --}}
                            <div class="action-buttons">
                                <a href="{{ URL::signedRoute('cuti.detail', $cuti->uuid) }}"
                                    class="btn-detail-gray">Detail</a>
                                <a href="{{ route('pdf', ['cuti' => $cuti->uuid]) }}" class="btn-download"
                                    title="Download PDF">
                                    <i class="fa-solid fa-download"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2rem;">
                            Anda belum pernah mengajukan cuti.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- CSS LENGKAP (Sesuai dengan yang Anda berikan, tidak diubah) --}}
<style>
.card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    border-bottom: 1px solid #eee;
}

.card-title {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #333;
    display: flex;
    align-items: center;
    gap: 8px;
}

.card-title i {
    color: #dc3545;
}

.card-body {
    padding: 20px;
}

.profile-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0 16px;
}

.profile-row {
    display: flex;
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
    align-items: flex-start;
}

.profile-label {
    font-weight: 600;
    color: #6c757d;
    width: 150px;
    flex-shrink: 0;
    font-size: 13px;
}

.profile-value {
    color: #333;
    flex: 1;
    font-size: 13px;
    font-weight: 600;
}

.leave-info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    text-align: center;
}

.leave-info-item h3 {
    font-size: 20px;
    margin: 0 0 4px 0;
    color: #d32f2f;
}

.leave-info-item p {
    margin: 0;
    color: #6c757d;
    font-weight: 500;
    font-size: 12px;
}

.alert {
    padding: 12px 15px;
    margin-bottom: 20px;
    border-radius: 4px;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-success {
    background-color: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
}

.btn-edit-outline {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 12px;
    background-color: transparent;
    border: 1px solid #dc3545;
    color: #dc3545;
    text-decoration: none;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-edit-outline:hover {
    background-color: #dc3545;
    color: white;
}

.btn-ajukan-cuti {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 12px;
    background-color: #28a745;
    border: 1px solid #dc3545;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-ajukan-cuti:hover {
    background-color: #218838;
    border-color: #218838;
}

.table-responsive {
    overflow-x: auto;
}

.history-table {
    width: 100%;
    border-collapse: collapse;
}

.history-table th,
.history-table td {
    padding: 12px 10px;
    font-size: 12px;
    border-bottom: 1px solid #dee2e6;
    vertical-align: middle;
    text-align: center;
}

.history-table tr:hover {
    background-color: #f8f9fa;
}

.history-table.pengajuan-cuti thead th {
    background-color: #fee2e2;
    color: #333;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #fdd7d7;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    /* Menambah ini agar center secara horizontal */
    padding: 5px 12px;
    border-radius: 50px;
    /* Membuat bentuknya menjadi seperti pil */
    font-size: 0.75rem;
    /* Sedikit menyesuaikan ukuran font */
    font-weight: 500;
    line-height: 1;
    min-width: 100px;
    /* Menyesuaikan lebar minimum */
}

.status-badge i {
    margin-right: 6px;
    /* Jarak antara ikon dan tulisan */
}

/* Warna untuk setiap status */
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

.action-buttons {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.btn-detail-gray,
.btn-download {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 8px;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 500;
    transition: background-color 0.3s ease;
}

.btn-detail-gray {
    background-color: #6c757d;
}

.btn-detail-gray:hover {
    background-color: #5a6268;
}

.btn-download {
    background-color: #fd7e14;
}

.btn-download:hover {
    background-color: #e8690b;
}
</style>
@endsection