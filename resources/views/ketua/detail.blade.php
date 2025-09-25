@extends('layouts.app')

@section('title', 'Detail Pengajuan Cuti')

@section('content')
{{-- Data contoh untuk memastikan tampilan tidak error --}}
@php
$cuti = $cuti ?? (object)[
'id' => 1,
'user' => (object)[
'nama' => 'Pegawai Contoh', 'nip' => '031', 'jabatan' => 'Staf Pelaksana', 'gol_ruang' => 'III/a',
],
'jenis_cuti' => 'Cuti Melahirkan', 'created_at' => '2025-08-28',
'tanggal_mulai' => '2025-08-29', 'tanggal_selesai' => '2026-08-13',
'alasan' => 'Persiapan dan pemulihan pasca melahirkan.', 'alamat_cuti' => 'Jl. Merpati No. 123, Sidoarjo',
'status' => 'Menunggu', 'status_atasan' => 'Menunggu', 'status_petugas' => 'Menunggu',
];
@endphp

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-file-invoice"></i> Detail Pengajuan Cuti</h2>
    </div>
    <div class="card-body">
        <div class="detail-grid">
            {{-- Info Cuti --}}
            <div class="detail-section">
                <h3><i class="fa-solid fa-calendar-day"></i> Rincian Cuti</h3>
                <dl class="info-list">
                    <dt>Jenis Cuti</dt>
                    <dd>{{ $cuti->jenis_cuti }}</dd>
                    <dt>Tanggal Mulai</dt>
                    <dd>{{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d F Y') }}</dd>
                    <dt>Tanggal Selesai</dt>
                    <dd>{{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d F Y') }}</dd>
                    <dt>Lama Cuti</dt>
                    <dd>{{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->diffInDays($cuti->tanggal_selesai) + 1 }} Hari
                    </dd>
                </dl>
            </div>
            {{-- Alasan & Alamat --}}
            <div class="detail-section">
                <h3><i class="fa-solid fa-comment-alt"></i> Alasan & Alamat</h3>
                <dl class="info-list">
                    <dt>Alasan</dt>
                    <dd>{{ $cuti->alasan }}</dd>
                    <dt>Alamat Selama Cuti</dt>
                    <dd>{{ $cuti->alamat_cuti ?? '-' }}</dd>
                </dl>
            </div>

            {{-- Tampilan Alur Persetujuan --}}
            <div class="detail-section full-width">
                <h3><i class="fa-solid fa-sitemap"></i> Alur Persetujuan</h3>
                <div class="approval-flow">
                    {{-- Langkah 1: Pegawai --}}
                    <div class="flow-step completed">
                        <div class="step-icon"><i class="fa-solid fa-pen-to-square"></i></div>
                        <div class="step-info">
                            <div class="step-title">Pegawai</div>
                            <div class="step-status">Telah Mengajukan</div>
                        </div>
                    </div>

                    @foreach (['petugas_cuti' => 'Petugas Cuti', 'atasan' => 'Atasan Langsung', 'ketua' => 'Ketua /
                    Pejabat'] as $level => $title)
                    @php
                    $approval = $cuti->approvals->where('level', $level)->first();
                    $status = $approval ? $approval->status : 'pending';
                    $class = ''; $icon = 'fa-solid fa-clock'; $text = 'Menunggu';
                    switch ($status) {
                    case 'disetujui':
                    $class = 'completed'; $icon = 'fa-solid fa-check'; $text = 'Disetujui'; break;
                    case 'ditolak':
                    $class = 'rejected'; $icon = 'fa-solid fa-times'; $text = 'Ditolak'; break;
                    case 'ditangguhkan':
                    $class = 'suspended'; $icon = 'fa-solid fa-pause-circle'; $text = 'Ditangguhkan'; break;
                    }
                    @endphp
                    <div class="flow-step {{ $class }}">
                        <div class="step-icon"><i class="{{ $icon }}"></i></div>
                        <div class="step-info">
                            <div class="step-title">{{ $title }}</div>
                            <div class="step-status">{{ $text }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
</div>
{{-- [PERBAIKAN] Tombol Aksi di Footer hanya tombol Kembali --}}
<div class="card-footer">
    <a href="{{ url()->previous() }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</div>

</div>

<style>
.card-body {
    padding: 2rem;
    /* Padding atas, kiri, kanan tetap */
    padding-bottom: 4rem;
    /* [TAMBAHAN] Padding bawah dibuat lebih besar */
}

.card-header {
    display: flex;
    background-color: transparent;
    /* [FIX] Latar belakang dibuat transparan */
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    border-bottom: 1px solid #eee;
    /* Garis bawah tetap ada agar rapi */
}

.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}

.detail-section h3 {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 16px;
    color: #333;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
    margin-top: 0;
    margin-bottom: 1rem;
}

.detail-section.full-width {
    grid-column: 1 / -1;
}

.info-list {
    display: grid;
    grid-template-columns: 150px auto;
    gap: 8px;
}

.info-list dt {
    font-weight: 600;
    color: #555;
}

.info-list dd {
    margin: 0;
}

/* TAMBAHKAN KODE BARU INI */
.card-footer {
    /* Pastikan latar belakangnya putih agar menyatu */
    padding: 1rem 1.25rem;
    /* Memberi jarak di dalam area tombol */
    border-top: -20px solid #eee;
    /* Garis pemisah tipis dari konten di atas */
    text-align: right;
    /* Memposisikan tombol ke kanan */
}


.btn {
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all .3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-secondary {
    background-color: #6c757d;
    color: #fff;
}

.approval-flow {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
    position: relative;
}

.approval-flow::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 5%;
    right: 5%;
    height: 2px;
    background-color: #e9ecef;
    z-index: 1;
}

.flow-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    width: 120px;
    z-index: 2;
}

.step-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #e9ecef;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    border: 2px solid #fff;
}

.step-info {
    margin-top: 10px;
}

.step-title {
    font-weight: 600;
    font-size: 14px;
    color: #495057;
}

.step-status {
    font-size: 12px;
    color: #6c757d;
}

.flow-step.completed .step-icon {
    background-color: #28a745;
    color: #fff;
}

.flow-step.completed .step-title {
    color: #28a745;
}

.flow-step.rejected .step-icon {
    background-color: #dc3545;
    color: #fff;
}

.flow-step.rejected .step-title {
    color: #dc3545;
}

.flow-step.suspended .step-icon {
    background-color: #ffe8cc;
    color: #995404;
}

.flow-step.suspended .step-title {
    color: #995404;
}
</style>
@endsection