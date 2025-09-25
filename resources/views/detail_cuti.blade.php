@php
// --- Menentukan Layout & URL Kembali Berdasarkan Role ---
switch (Auth::user()->role) {
case 'pegawai':
$backUrl = route('pegawai.dashboard');
break;
case 'atasan':
$backUrl = route('atasan.dashboard');
break;
case 'petugas_cuti':
$backUrl = route('petugas.dashboard');
break;
case 'ketua':
$backUrl = route('ketua.dashboard');
break;
default:
$backUrl = url('/'); // fallback
break;
}

$layout = match (Auth::user()->role) {
'pegawai' => 'layouts.pegawai',
'atasan' => 'layouts.atasan',
'petugas_cuti' => 'layouts.petugas',
'ketua' => 'layouts.app',
default => 'layouts.app', // fallback umum
};
@endphp
@extends($layout)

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
                    <dd>{{ $cuti->jenis_cuti_display }}</dd>
                    <dt>Tanggal Mulai</dt>
                    <dd>{{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d F Y') }}</dd>
                    <dt>Tanggal Selesai</dt>
                    <dd>{{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d F Y') }}</dd>
                    <dt>Lama Cuti</dt>
                    <dd>{{ $cuti->lama_cuti }} Hari Kerja</dd>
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

            {{-- ======================================================================= --}}
            {{-- =================== ALUR PERSETUJUAN YANG DIPERBAIKI ================== --}}
            {{-- ======================================================================= --}}
            <div class="detail-section full-width">
                <h3><i class="fa-solid fa-sitemap"></i> Alur Persetujuan</h3>
                <div class="approval-flow">
                    @php
                    $isStopped = false; // Flag untuk menandai jika alur berhenti
                    @endphp

                    {{-- Langkah 1: Pegawai Mengajukan --}}
                    <div class="flow-step completed">
                        <div class="step-icon"><i class="fa-solid fa-pen-to-square"></i></div>
                        <div class="step-info">
                            <div class="step-title">Anda</div>
                            <div class="step-status">Telah Mengajukan</div>
                            <div class="step-date">
                                {{ \Carbon\Carbon::parse($cuti->tanggal_pengajuan)->format('d M Y') }}</div>
                        </div>
                    </div>

                    {{-- Langkah 2, 3, 4: Petugas, Atasan, Ketua --}}
                    @foreach (['petugas_cuti' => 'Petugas Cuti', 'atasan' => 'Atasan Langsung', 'ketua' => 'Ketua /
                    Pejabat'] as $level => $title)
                    @php
                    $approval = $cuti->approvals->where('level', $level)->first();
                    $status = 'Menunggu';
                    $class = '';
                    $icon = 'fa-solid fa-clock';
                    $catatan = null;
                    $tanggal = '';

                    if ($isStopped) {
                    $status = 'Waiting';
                    $class = 'waiting';
                    $icon = 'fa-solid fa-hourglass-half';
                    } elseif ($approval) {
                    $tanggal = $approval->approved_at ? \Carbon\Carbon::parse($approval->approved_at)->format('d M Y') :
                    '';
                    $catatan = $approval->catatan;

                    switch ($approval->status) {
                    case 'disetujui':
                    $status = 'Disetujui';
                    $class = 'completed';
                    $icon = 'fa-solid fa-check';
                    break;
                    case 'ditolak':
                    $status = 'Ditolak';
                    $class = 'rejected';
                    $icon = 'fa-solid fa-times';
                    $isStopped = true;
                    break;
                    // [BARU] Tambahkan case untuk status lain
                    case 'dibatalkan':
                    $status = 'Dibatalkan';
                    $class = 'canceled';
                    $icon = 'fa-solid fa-ban';
                    $isStopped = true;
                    break;
                    case 'menunggu_pembatalan':
                    $status = 'Menunggu Pembatalan';
                    $class = 'suspended';
                    $icon = 'fa-solid fa-pause-circle';
                    $isStopped = true;
                    break;
                    case 'pending':
                    $status = 'Menunggu';
                    break;
                    default:
                    $status = ucfirst($approval->status);
                    break;
                    }
                    }
                    @endphp

                    <div class="flow-step {{ $class }}" title="{{ $catatan }}">
                        <div class="step-icon"><i class="{{ $icon }}"></i></div>
                        <div class="step-info">
                            <div class="step-title">{{ $title }}</div>
                            <div class="step-status">{{ $status }}</div>
                            <div class="step-date">{{ $tanggal }}</div>
                            @if (!empty($catatan))
                            <div class="step-catatan">
                                <i class="fa-solid fa-comment-dots"></i>
                                <em>"{{ $catatan }}"</em>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ======================================================================= --}}
        {{-- ===================== BAGIAN TOMBOL AKSI YANG BARU ==================== --}}
        {{-- ======================================================================= --}}
        <div class="form-actions">
            <a href="{{ $backUrl }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>

            <a href="{{ route('pdf', ['cuti' => $cuti->uuid]) }}" class="btn btn-primary">
                <i class="fa-solid fa-file-pdf"></i> Download PDF
            </a>

            {{-- [UBAH] Tampilkan tombol jika user adalah pegawai, petugas, ATAU atasan --}}
            @if (in_array(Auth::user()->role, ['pegawai', 'petugas_cuti', 'atasan']))
            @php
            $today = now()->startOfDay();
            $tanggalMulai = \Carbon\Carbon::parse($cuti->tanggal_mulai)->startOfDay();
            $tanggalSelesai = \Carbon\Carbon::parse($cuti->tanggal_selesai)->startOfDay();

            // [UBAH] Membuat nama route dinamis sesuai role user
            $routeName = Auth::user()->role . '.cuti.batal';
            @endphp

            {{-- Tombol 1: Batalkan Cuti (jika status 'pending') --}}
            @if ($cuti->status === 'pending')
            <form action="{{ route($routeName, $cuti->uuid) }}" method="POST" class="form-batal-cuti"
                style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fa-solid fa-times-circle"></i> Batalkan Pengajuan
                </button>
            </form>
            @endif

            {{-- Tombol 2: Batalkan/Sesuaikan Cuti (jika sudah disetujui dan belum selesai) --}}
            @if ($cuti->status === 'disetujui' && $today->lte($tanggalSelesai))
            <form action="{{ route($routeName, $cuti->uuid) }}" method="POST" class="form-batal-cuti"
                style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-warning">
                    <i class="fa-solid fa-edit"></i> Batalkan / Sesuaikan Cuti
                </button>
            </form>
            @endif
            @endif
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
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.btn-primary {
    background-color: #ff000dff;
    color: #fff;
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

/* Approval Flow Styles */
.approval-flow {
    display: flex;
    justify-content: space-around;
    align-items: flex-start;
    margin-top: 30px;
    position: relative;
    padding: 0;
}

.approval-flow::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 15%;
    right: 15%;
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
    flex: 1;
    max-width: 150px;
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
    border: 3px solid #fff;
}

.step-info {
    width: 100%;
}

.step-title {
    font-weight: 600;
    font-size: 13px;
    color: #495057;
    margin-bottom: 4px;
}

.step-status {
    font-size: 12px;
    color: #6c757d;
    font-style: italic;
}

.step-date {
    font-size: 10px;
    color: #adb5bd;
    margin-top: 4px;
}

.step-catatan {
    font-size: 11px;
    color: #721c24;
    margin-top: 8px;
    padding: 5px;
    border-top: 1px dotted #f8d7da;
    max-width: 140px;
    word-wrap: break-word;
    margin-left: auto;
    margin-right: auto;
}

.step-catatan i {
    margin-right: 4px;
}

.flow-step.completed .step-icon {
    background-color: #28a745;
    color: #fff;
}

.flow-step.rejected .step-icon {
    background-color: #dc3545;
    color: #fff;
}

.flow-step.canceled .step-icon {
    background-color: #6c757d;
    color: #fff;
}

.flow-step.suspended .step-icon {
    background-color: #ffc107;
    color: #212529;
}

@media (max-width: 768px) {
    .approval-flow::before {
        left: 10%;
        right: 10%;
    }
}

@media (max-width: 480px) {
    .detail-grid {
        grid-template-columns: 1fr;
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Script SweetAlert yang lebih fleksibel
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('.form-batal-cuti'); // Target semua form dengan class ini
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Ambil pesan konfirmasi dari tombol yang ditekan
            const buttonText = e.submitter.innerText.trim();
            let confirmMessage =
                `Pengajuan cuti ini akan diproses sesuai tindakan Anda (${buttonText}).`;
            let confirmTitle = 'Anda Yakin?';

            if (buttonText.includes('Batalkan')) {
                confirmMessage = 'Tindakan ini tidak dapat diurungkan.';
            }

            Swal.fire({
                title: confirmTitle,
                text: confirmMessage,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Lanjutkan!',
                cancelButtonText: 'Tidak'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // Lanjutkan submit form jika dikonfirmasi
                }
            });
        });
    });
});
</script>
@endpush