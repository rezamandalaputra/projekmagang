@extends('layouts.petugas')

@section('title', 'Dashboard')

@section('content')
{{-- Card Profil Pegawai --}}
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-user-circle"></i> Profil Saya</h2>
        <a href="{{ route('petugas.profil.edit') }}" class="btn-edit-profile" title="Edit Profil">
            <i class="fa-solid fa-user-pen"></i> Edit
        </a>
    </div>
    <div class="card-body" style="padding: 2rem;">
        <div class="profile-grid">
            {{-- [PERBAIKAN] Menggunakan variabel $petugas --}}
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
                <div class="profile-value">{{ $user->gol_ruang }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">Jabatan</div>
                <div class="profile-value">{{ $user->jabatan }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">Masa Kerja</div>
                <div class="profile-value">{{ $user->masa_kerja }} Tahun</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">No. Telepon</div>
                <div class="profile-value">{{ $user->no_telp }}</div>
            </div>
            <div class="profile-row full-width">
                <div class="profile-label">Alamat</div>
                <div class="profile-value">{{ $user->alamat }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Card Informasi Cuti --}}
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-calendar-alt"></i> Informasi Cuti Anda</h2>
        <a href="{{ route('petugas.cuti.create') }}" class="btn-new-leave"><i class="fa-solid fa-plus"></i> Ajukan Cuti
            Baru</a>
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
        <h2 class="card-title"><i class="fa-solid fa-history"></i> Riwayat Pengajuan Cuti</h2>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="history-table">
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
                        <td>{{ \Carbon\Carbon::parse($cuti->created_at)->format('d F Y') }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d M Y') }} -
                            {{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d M Y') }}
                        </td>
                        <td>{{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->diffInDays($cuti->tanggal_selesai) + 1 }}
                            Hari</td>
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
                            <div class="action-buttons">
                                <a href="{{ URL::signedRoute('cuti.detail', $cuti->uuid) }}"
                                    class="btn-detail">Detail</a>
                                <a href="{{ URL::signedRoute('cuti.detail', $cuti->uuid) }}" class="btn-download"
                                    title="Download PDF">
                                    <i class="fa-solid fa-download"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2rem; color: #6c757d;">
                            Anda belum pernah mengajukan cuti.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
/* General Card Styling */
.card {
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    margin-bottom: 15px;
}

.card-header {
    padding: 12px 16px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-title {
    font-size: 20px;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 6px;
}

.card-title i {
    color: #d32f2f;
}

.card-body {
    padding: 16px;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
    padding: 8px 12px;
    border-radius: 5px;
    margin-bottom: 12px;
    font-size: 13px;
}

/* Profile Grid */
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

.profile-row:last-child {
    border-bottom: none;
}

.profile-label {
    font-weight: 600;
    color: #6c757d;
    width: 120px;
    flex-shrink: 0;
    font-size: 15px;
}

.profile-value {
    color: #333;
    flex: 1;
    font-size: 15px;
    font-weight: 600;
}

/* PERBAIKAN: Leave Info Grid */
.leave-info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    text-align: center;
}

.leave-info-item {
    padding: 12px 8px;
    border-radius: 6px;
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
    font-size: 15px;
}

/* Buttons */
.btn-edit-profile {
    background-color: transparent;
    border: 1px solid #d32f2f;
    color: #d32f2f;
    padding: 5px 10px;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 15px;
}

.btn-edit-profile:hover {
    background-color: #d32f2f;
    color: white;
}

.btn-new-leave {
    background-color: #28a745;
    color: white;
    padding: 6px 12px;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 600;
    transition: background-color 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 15px;
}

.btn-new-leave:hover {
    background-color: #218838;
}

.action-buttons {
    display: flex;
    gap: 3px;
    justify-content: center;
}

.btn-detail,
.btn-download {
    padding: 3px 8px;
    border-radius: 3px;
    text-decoration: none;
    color: white;
    font-size: 15px;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.btn-detail {
    background-color: #6c757d;
}

.btn-download {
    background-color: #fd7e14;
}

/* History Table */
.history-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 8px;
    font-size: 13px;
}

.history-table th,
.history-table td {
    border: 1px solid #dee2e6;
    padding: 8px 6px;
    text-align: center;
    vertical-align: middle;
}

.history-table th {
    background-color: #fee2e2;
    color: #333;
    font-size: 12px;
    font-weight: 600;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 5px 12px;
    border-radius: 50px;
    /* Membuat bentuknya menjadi seperti pil */
    font-size: 0.75rem;
    font-weight: 500;
    line-height: 1;
    min-width: 100px;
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
</style>
@endsection