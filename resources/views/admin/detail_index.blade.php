@extends('layouts.admin')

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

                    {{-- Langkah 1: Pegawai Mengajukan (Status Selalu Selesai) --}}
                    <div class="flow-step completed">
                        <div class="step-icon"><i class="fa-solid fa-pen-to-square"></i></div>
                        <div class="step-info">
                            <div class="step-title">Pegawai</div>
                            <div class="step-status">Telah Mengajukan</div>
                        </div>
                    </div>

                    {{-- Langkah 2: Verifikasi Petugas Cuti --}}
                    @php
                    $approvalPetugas = $cuti->approvals->where('level', 'petugas_cuti')->first();
                    $statusPetugas = $approvalPetugas ? $approvalPetugas->status : 'pending';

                    $classPetugas = '';
                    $iconPetugas = 'fa-solid fa-clock';
                    $statusTextPetugas = 'Menunggu';

                    switch ($statusPetugas) {
                    case 'disetujui':
                    $classPetugas = 'completed';
                    $iconPetugas = 'fa-solid fa-check';
                    $statusTextPetugas = 'Disetujui';
                    break;
                    case 'ditolak':
                    $classPetugas = 'rejected';
                    $iconPetugas = 'fa-solid fa-times';
                    $statusTextPetugas = 'Ditolak';
                    break;
                    case 'ditangguhkan':
                    $classPetugas = 'suspended';
                    $iconPetugas = 'fa-solid fa-pause-circle';
                    $statusTextPetugas = 'Ditangguhkan';
                    break;
                    }
                    @endphp
                    <div class="flow-step {{ $classPetugas }}">
                        <div class="step-icon"><i class="{{ $iconPetugas }}"></i></div>
                        <div class="step-info">
                            <div class="step-title">Petugas Cuti</div>
                            <div class="step-status">{{ $statusTextPetugas }}</div>
                        </div>
                    </div>

                    {{-- Langkah 3: Persetujuan Atasan Langsung --}}
                    @php
                    $approvalAtasan = $cuti->approvals->where('level', 'atasan')->first();
                    $statusAtasan = $approvalAtasan ? $approvalAtasan->status : 'pending';

                    $classAtasan = '';
                    $iconAtasan = 'fa-solid fa-clock';
                    $statusTextAtasan = 'Menunggu';

                    switch ($statusAtasan) {
                    case 'disetujui':
                    $classAtasan = 'completed';
                    $iconAtasan = 'fa-solid fa-check';
                    $statusTextAtasan = 'Disetujui';
                    break;
                    case 'ditolak':
                    $classAtasan = 'rejected';
                    $iconAtasan = 'fa-solid fa-times';
                    $statusTextAtasan = 'Ditolak';
                    break;
                    case 'ditangguhkan':
                    $classAtasan = 'suspended';
                    $iconAtasan = 'fa-solid fa-pause-circle';
                    $statusTextAtasan = 'Ditangguhkan';
                    break;
                    }
                    @endphp
                    <div class="flow-step {{ $classAtasan }}">
                        <div class="step-icon"><i class="{{ $iconAtasan }}"></i></div>
                        <div class="step-info">
                            <div class="step-title">Atasan Langsung</div>
                            <div class="step-status">{{ $statusTextAtasan }}</div>
                        </div>
                    </div>

                    {{-- Langkah 4: Keputusan Ketua / Pejabat Berwenang --}}
                    @php
                    $approvalKetua = $cuti->approvals->where('level', 'ketua')->first();
                    $statusKetua = $approvalKetua ? $approvalKetua->status : 'pending'; // Default ke pending jika belum

                    $classKetua = '';
                    $iconKetua = 'fa-solid fa-clock'; // Ikon default (menunggu)
                    $statusText = 'Menunggu';

                    switch ($statusKetua) {
                    case 'disetujui':
                    $classKetua = 'completed';
                    $iconKetua = 'fa-solid fa-check';
                    $statusText = 'Disetujui';
                    break;
                    case 'ditolak':
                    $classKetua = 'rejected';
                    $iconKetua = 'fa-solid fa-times';
                    $statusText = 'Ditolak';
                    break;
                    case 'ditangguhkan':
                    $classKetua = 'suspended'; // Class CSS baru
                    $iconKetua = 'fa-solid fa-pause-circle'; // Ikon untuk ditangguhkan
                    $statusText = 'Ditangguhkan';
                    break;
                    }
                    @endphp
                    <div class="flow-step {{ $classKetua }}">
                        <div class="step-icon"><i class="{{ $iconKetua }}"></i></div>
                        <div class="step-info">
                            <div class="step-title">Ketua / Pejabat</div>
                            <div class="step-status">{{ $statusText }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- [PERBAIKAN] Tombol Aksi di Footer hanya tombol Kembali --}}
    <div class="card-footer">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<style>
.card-body {
    padding: 2rem;
}

.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}

.flow-step.suspended .step-icon {
    background-color: #ffe8cc;
    /* Oranye muda */
    color: #995400;
    /* Oranye tua */
}

.flow-step.suspended .step-title {
    color: #995400;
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

.card-footer {
    margin-top: 30px;
    text-align: right;
    border-top: 1px solid #eee;
    padding: 20px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    background-color: #f8f9fa;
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
</style>
@endsection