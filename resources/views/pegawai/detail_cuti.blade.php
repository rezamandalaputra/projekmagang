@extends('layouts.pegawai')

@section('title', 'Detail Riwayat Cuti')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-file-invoice"></i> Detail Riwayat Pengajuan Cuti</h2>
    </div>
    <div class="card-body">
        <div class="detail-grid">
            {{-- Info Cuti --}}
            <div class="detail-section">
                <h3><i class="fa-solid fa-calendar-day"></i> Rincian Cuti</h3>
                <dl class="profile-info">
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
                <dl class="profile-info">
                    <dt>Alasan</dt>
                    <dd>{{ $cuti->alasan }}</dd>
                    <dt>Alamat Selama Cuti</dt>
                    <dd>{{ $cuti->alamat }}</dd>
                </dl>
            </div>

            {{-- Tampilan Alur Persetujuan --}}
            <div class="detail-section full-width">
                <h3><i class="fa-solid fa-sitemap"></i> Alur Persetujuan</h3>
                <div class="approval-flow">
                    {{-- Langkah 1: Pegawai Mengajukan --}}
                    <div class="flow-step completed">
                        <div class="step-icon"><i class="fa-solid fa-pen-to-square"></i></div>
                        <div class="step-info">
                            <div class="step-title">Pegawai</div>
                            <div class="step-status">Telah Mengajukan</div>
                        </div>
                    </div>

                    {{-- Langkah 2: Verifikasi Petugas Cuti --}}
                    @php
                    $approvalPetugas = $cuti->approval_cuti->where('level', 'petugas_cuti')->first();
                    $statusPetugas = $approvalPetugas ? $approvalPetugas->status : 'pending';
                    $classPetugas = ($statusPetugas == 'disetujui') ? 'completed' : (($statusPetugas == 'ditolak') ?
                    'rejected' : '');
                    $iconPetugas = ($statusPetugas == 'disetujui') ? 'fa-solid fa-check' : (($statusPetugas ==
                    'ditolak') ? 'fa-solid fa-times' : 'fa-solid fa-clock');
                    @endphp
                    <div class="flow-step {{ $classPetugas }}">
                        <div class="step-icon"><i class="{{ $iconPetugas }}"></i></div>
                        <div class="step-info">
                            <div class="step-title">Petugas Cuti</div>
                            <div class="step-status">
                                {{ ucfirst($statusPetugas == 'pending' ? 'Menunggu' : $statusPetugas) }}</div>
                        </div>
                    </div>

                    {{-- Langkah 3: Persetujuan Atasan Langsung --}}
                    @php
                    $approvalAtasan = $cuti->approval_cuti->where('level', 'atasan')->first();
                    $statusAtasan = $approvalAtasan ? $approvalAtasan->status : 'pending';
                    $classAtasan = ($statusAtasan == 'disetujui') ? 'completed' : (($statusAtasan == 'ditolak') ?
                    'rejected' : '');
                    $iconAtasan = ($statusAtasan == 'disetujui') ? 'fa-solid fa-check' : (($statusAtasan == 'ditolak') ?
                    'fa-solid fa-times' : 'fa-solid fa-clock');
                    @endphp
                    <div class="flow-step {{ $classAtasan }}">
                        <div class="step-icon"><i class="{{ $iconAtasan }}"></i></div>
                        <div class="step-info">
                            <div class="step-title">Atasan Langsung</div>
                            <div class="step-status">
                                {{ ucfirst($statusAtasan == 'pending' ? 'Menunggu' : $statusAtasan) }}</div>
                        </div>
                    </div>

                    {{-- Langkah 4: Keputusan Ketua / Pejabat Berwenang --}}
                    @php
                    $approvalKetua = $cuti->approval_cuti->where('level', 'ketua')->first();
                    // Jika approval ketua tidak ada, gunakan status cuti utama
                    $statusKetua = $approvalKetua ? $approvalKetua->status : $cuti->status;
                    $classKetua = ($statusKetua == 'disetujui') ? 'completed' : (($statusKetua == 'ditolak') ?
                    'rejected' : '');
                    $iconKetua = ($statusKetua == 'disetujui') ? 'fa-solid fa-check' : (($statusKetua == 'ditolak') ?
                    'fa-solid fa-times' : 'fa-solid fa-clock');
                    @endphp
                    <div class="flow-step {{ $classKetua }}">
                        <div class="step-icon"><i class="{{ $iconKetua }}"></i></div>
                        <div class="step-info">
                            <div class="step-title">Ketua / Pejabat</div>
                            <div class="step-status">
                                {{ ucfirst($statusKetua == 'pending' ? 'Menunggu' : $statusKetua) }}</div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
                    <a href="#" class="btn btn-primary">
                        <i class="fa-solid fa-file-pdf"></i> Download PDF
                    </a>

                    {{-- =================================================================== --}}
                    {{-- ===================== BAGIAN YANG DIUBAH ===================== --}}
                    {{-- =================================================================== --}}

                    {{-- Kondisi @if dihapus SEMENTARA untuk melihat posisi tombol --}}
                    @if($cuti->status === 'pending')
                    {{-- Form untuk pembatalan, diberi id agar mudah diakses oleh JavaScript --}}
                    <form id="form-batal-cuti" action="{{ route('pegawai.cuti.batalkan', $cuti->id) }}" method="POST"
                        style="display: inline;">
                        @csrf

                        {{-- [PERBAIKAN] Method PATCH wajib ada untuk rute update/pembatalan --}}
                        @method('PATCH')

                        {{-- [PERBAIKAN] Tombol diubah menjadi type="button" dan diberi id --}}
                        <button type="button" id="btn-batal" class="btn btn-danger">
                            {{-- [PERBAIKAN] Ikon ditambahkan di sini --}}
                            <i class="fa-solid fa-times-circle"></i>
                            Batalkan
                        </button>
                    </form>
                    @endif

                    {{-- =================================================================== --}}
                    {{-- =================== AKHIR BAGIAN YANG DIUBAH =================== --}}
                    {{-- =================================================================== --}}

                </div>
            </div>
        </div>
    </div>
</div>

<style>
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
}

.detail-section.full-width {
    grid-column: 1 / -1;
}

.profile-info {
    display: grid;
    grid-template-columns: 150px auto;
    gap: 8px;
}

.profile-info dt {
    font-weight: 600;
    color: #555;
}

.profile-info dd {
    margin: 0;
}

.form-actions {
    margin-top: 40px;
    text-align: right;
    border-top: 1px solid #eee;
    padding-top: 25px;
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    align-items: center;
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

.btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
}

.btn-primary {
    background-color: #d32f2f;
    color: #fff;
}

.btn-secondary {
    background-color: #6c757d;
    color: #fff;
}

.btn-danger {
    background-color: #ffc107;
    color: #212529;
}

.btn-danger:hover {
    background-color: #e0a800;
}

.approval-flow {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-top: 30px;
    position: relative;
    padding: 0;
}

.approval-flow::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 50px;
    right: 50px;
    height: 2px;
    background-color: #e9ecef;
    z-index: 1;
}

.flow-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    position: relative;
    z-index: 2;
    flex: 0 0 auto;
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
    font-size: 16px;
    margin-bottom: 12px;
}

.step-info {
    width: 100%;
}

.step-title {
    font-weight: 600;
    font-size: 13px;
    color: #495057;
    margin-bottom: 4px;
    line-height: 1.2;
}

.step-status {
    font-size: 11px;
    color: #6c757d;
    line-height: 1.2;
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

/* Responsive untuk tablet */
@media (max-width: 768px) {
    .approval-flow::before {
        left: 30px;
        right: 30px;
    }

    .step-title {
        font-size: 12px;
    }

    .step-status {
        font-size: 10px;
    }
}

/* Responsive untuk mobile */
@media (max-width: 480px) {
    .approval-flow {
        flex-direction: column;
        gap: 20px;
    }

    .approval-flow::before {
        display: none;
    }

    .flow-step {
        width: 100%;
        flex-direction: row;
        text-align: left;
        justify-content: flex-start;
        gap: 15px;
    }

    .step-icon {
        margin-bottom: 0;
    }

    .form-actions {
        flex-direction: column;
        gap: 10px;
    }

    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endsection

@push('scripts')
{{-- Pastikan Anda sudah memanggil library SweetAlert2 sebelum script ini --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Cari tombol batal berdasarkan id-nya
    const btnBatal = document.getElementById('btn-batal');

    if (btnBatal) {
        btnBatal.addEventListener('click', function(e) {
            e.preventDefault(); // Mencegah form langsung terkirim

            Swal.fire({
                title: 'Anda Yakin?',
                text: "Pengajuan cuti ini akan dibatalkan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Batalkan!',
                cancelButtonText: 'Tidak Jadi'
            }).then((result) => {
                // Jika pengguna menekan tombol "Ya, Batalkan!"
                if (result.isConfirmed) {
                    // Kirim form pembatalan
                    document.getElementById('form-batal-cuti').submit();
                }
            })
        });
    }
});
</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
@endpush