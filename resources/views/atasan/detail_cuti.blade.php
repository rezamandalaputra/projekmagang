@extends('layouts.atasan')

@section('title', 'Detail Riwayat Cuti')

@section('content')

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-file-invoice"></i> Detail Riwayat Cuti</h2>
    </div>
    <div class="card-body">

        {{-- Tampilan Informasi Pegawai dan Rincian Cuti --}}
        <div class="detail-container">
            <div class="detail-section-column">
                <h3 class="section-title"><i class="fa-solid fa-user"></i> Informasi Pegawai</h3>
                <div class="info-row">
                    <span class="info-label">Nama Lengkap</span>
                    <span class="info-value">{{ $cuti->user->nama }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Pangkat dan Gol/Ruang</span>
                    <span class="info-value">{{ $cuti->user->gol_ruang ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Masa Kerja</span>
                    <span
                        class="info-value">{{ isset($cuti->user->masa_kerja) ? $cuti->user->masa_kerja . ' Tahun' : '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Alamat</span>
                    <span class="info-value">{{ $cuti->user->alamat ?? '-' }}</span>
                </div>
            </div>
            <div class="detail-section-column">
                <h3 class="section-title-spacer">&nbsp;</h3>
                <div class="info-row">
                    <span class="info-label">NIP</span>
                    <span class="info-value">{{ $cuti->user->nip }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Jabatan</span>
                    <span class="info-value">{{ $cuti->user->jabatan ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">No. Telepon</span>
                    <span class="info-value">{{ $cuti->user->no_telp ?? '-' }}</span>
                </div>
            </div>
        </div>

        <div class="detail-container">
            <div class="detail-section-column">
                <h3 class="section-title"><i class="fa-solid fa-calendar-day"></i> Rincian Cuti</h3>
                <div class="info-row">
                    <span class="info-label">Jenis Cuti</span>
                    <span class="info-value">{{ $cuti->jenis_cuti }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Periode Cuti</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d M Y') }} s/d
                        {{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d M Y') }}</span>
                </div>
            </div>
            <div class="detail-section-column">
                <h3 class="section-title-spacer">&nbsp;</h3>
                <div class="info-row">
                    <span class="info-label">Tanggal Pengajuan</span>
                    <span
                        class="info-value">{{ \Carbon\Carbon::parse($cuti->tanggal_pengajuan)->format('d M Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Lama Cuti</span>
                    <span
                        class="info-value">{{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->diffInDays($cuti->tanggal_selesai) + 1 }}
                        Hari</span>
                </div>
            </div>
        </div>

        <h3 class="section-title"><i class="fa-solid fa-comment-dots"></i> Alasan Pengajuan Cuti</h3>
        <p class="reason-text">{{ $cuti->alasan }}</p>

        {{-- [BARU] Menambahkan bagian Alur Persetujuan --}}
        <h3 class="section-title"><i class="fa-solid fa-sitemap"></i> Alur Persetujuan</h3>
        <div class="timeline">
            {{-- Tahap 1: Pegawai --}}
            <div class="timeline-item active">
                <div class="timeline-icon">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div class="timeline-content">
                    <p class="timeline-title">Pegawai</p>
                    <p class="timeline-subtitle">Telah Mengajukan</p>
                </div>
            </div>
            {{-- Tahap 2: Petugas --}}
            <div class="timeline-item">
                <div class="timeline-icon">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <div class="timeline-content">
                    <p class="timeline-title">Petugas</p>
                    <p class="timeline-subtitle">Menunggu</p>
                </div>
            </div>
            {{-- Tahap 3: Atasan Langsung --}}
            <div class="timeline-item">
                <div class="timeline-icon">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="timeline-content">
                    <p class="timeline-title">Atasan Langsung</p>
                    <p class="timeline-subtitle">Menunggu</p>
                </div>
            </div>
            {{-- Tahap 4: Ketua / Pejabat Berwenang --}}
            <div class="timeline-item">
                <div class="timeline-icon">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="timeline-content">
                    <p class="timeline-title">Ketua / Pejabat Berwenang</p>
                    <p class="timeline-subtitle">Menunggu</p>
                </div>
            </div>
        </div>

    </div>

    {{-- Tombol Aksi (Tidak Ada Perubahan) --}}
    <div class="card-footer">
        <a href="{{ route('atasan.dashboard') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        <a href="#" onclick="alert('Fitur download PDF belum diimplementasikan.');" class="btn btn-danger">
            <i class="fa-solid fa-file-pdf"></i> Download PDF
        </a>
        @if(isset($cuti->status) && in_array($cuti->status, ['Menunggu', 'Disetujui']))
        <form action="{{ route('atasan.cuti.batal', $cuti->id) }}" method="POST"
            onsubmit="return confirm('Anda yakin ingin membatalkan pengajuan cuti ini?');" style="display:inline;">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-warning">
                <i class="fa-solid fa-times-circle"></i> Batal Pengajuan
            </button>
        </form>
        @endif
    </div>
</div>

<style>
/* ... CSS Card Header dan Footer tidak diubah ... */
.card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
}

.card-header {
    padding: 15px 20px;
    border-bottom: 1px solid #eee;
}

.card-title {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
}

.card-footer {
    background-color: #f8f9fa;
    padding: 1rem 1.25rem;
    border-top: 1px solid #eee;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

/* --- CSS UNTUK KONTEN BODY --- */
.card-body {
    padding: 24px;
}

.detail-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 16px;
}

.section-title,
.section-title-spacer {
    font-size: 1rem;
    font-weight: 600;
    color: #333;
    margin-top: 1.5rem;
    margin-bottom: 12px;
    padding-bottom: 8px;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
    gap: 8px;
}

.section-title:first-of-type {
    margin-top: 0;
}

.info-row {
    display: grid;
    grid-template-columns: 150px 1fr;
    margin-bottom: 12px;
    font-size: 0.9rem;
}

.info-label {
    color: #6c757d;
}

.info-value {
    color: #333;
    font-weight: 500;
}

.reason-text {
    color: #333;
    font-size: 0.9rem;
    font-weight: 500;
    line-height: 1.6;
    margin-top: -4px;
    padding-left: 5px;
}

.btn {
    padding: 8px 18px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    border: none;
    cursor: pointer;
}

.btn-secondary {
    background-color: #6c757d;
    color: #fff;
}

.btn-danger {
    background-color: #dc3545;
    color: #fff;
}

.btn-warning {
    background-color: #ffc107;
    color: #212529;
}

/* --- CSS UNTUK ALUR PERSETUJUAN (TIMELINE) --- */
.timeline {
    display: flex;
    justify-content: space-between;
    position: relative;
    margin-top: 20px;
    padding: 0 10px;
}

.timeline::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 10%;
    right: 10%;
    height: 2px;
    background-color: #e9ecef;
    z-index: 1;
}

.timeline-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    width: 25%;
    position: relative;
    z-index: 2;
}

.timeline-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #e9ecef;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    border: 2px solid #fff;
}

.timeline-content {
    margin-top: 10px;
}

.timeline-title {
    font-weight: 600;
    color: #333;
    margin: 0;
    font-size: 0.9rem;
}

.timeline-subtitle {
    font-size: 0.8rem;
    color: #6c757d;
    margin: 4px 0 0 0;
}

.timeline-item.active .timeline-icon {
    background-color: #28a745;
    color: #fff;
}

.timeline-item.active .timeline-title {
    color: #28a745;
}
</style>

@endsection