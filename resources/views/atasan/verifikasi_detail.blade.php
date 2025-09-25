@extends('layouts.atasan')
@section('title', 'Detail Verifikasi Cuti')
@section('content')

{{-- Bagian Utama: Tampilan Detail Cuti --}}
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-file-alt"></i> Detail Pengajuan Cuti</h2>
    </div>
    <div class="card-body" style="padding: 2rem;">
        {{-- Informasi Pegawai --}}
        <h3 class="section-subtitle"><i class="fa-solid fa-user"></i> Informasi Pegawai</h3>
        <div class="profile-grid">
            <div class="profile-row">
                <div class="profile-label">Nama Lengkap</div>
                <div class="profile-value">{{ $cuti->user->nama }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">NIP</div>
                <div class="profile-value">{{ $cuti->user->nip }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">Jabatan</div>
                <div class="profile-value">{{ $cuti->user->jabatan ?? '-' }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">No. Telepon</div>
                <div class="profile-value">{{ $cuti->user->no_telp ?? '-' }}</div>
            </div>
        </div>

        {{-- Rincian Cuti --}}
        <h3 class="section-subtitle"><i class="fa-solid fa-calendar-day"></i> Rincian Cuti</h3>
        <div class="profile-grid">
            <div class="profile-row">
                <div class="profile-label">Jenis Cuti</div>
                <div class="profile-value">{{ $cuti->jenis_cuti }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">Tanggal Pengajuan</div>
                <div class="profile-value">{{ \Carbon\Carbon::parse($cuti->tanggal_pengajuan)->format('d F Y') }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">Periode Cuti</div>
                <div class="profile-value">{{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d M Y') }} s/d
                    {{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d M Y') }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">Lama Cuti</div>
                <div class="profile-value">{{ $cuti->lama_cuti }} Hari Kerja</div>
            </div>
        </div>

        {{-- Alasan Cuti --}}
        <h3 class="section-subtitle"><i class="fa-solid fa-comment-dots"></i> Alasan Pengajuan Cuti</h3>
        <p class="reason-text">{{ $cuti->alasan }}</p>
    </div>

    {{-- Bagian Tombol Aksi --}}
    <div class="card-footer">
        <a href="{{ route('atasan.verifikasi') }}" class="btn btn-secondary btn-sm"><i
                class="fa-solid fa-arrow-left"></i> Kembali</a>
        <button type="button" class="btn btn-danger btn-sm" id="openTolakModal"><i class="fa-solid fa-times-circle"></i>
            Tolak</button>
        <button type="button" class="btn btn-warning btn-sm" id="openSuspendModal"><i
                class="fa-solid fa-pause-circle"></i> Ditangguhkan</button>
        <form action="{{ route('atasan.verifikasi.approve', $cuti) }}" method="POST" style="display:inline;"
            onsubmit="return confirm('Anda yakin ingin MENYETUJUI pengajuan ini?');">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-success btn-sm"><i class="fa-solid fa-check-circle"></i>
                Setujui</button>
        </form>
    </div>
</div>

{{-- MODAL PENOLAKAN (Sesuai Gambar 2 Anda) --}}
<div id="alasanTolakModal" class="modal">
    <div class="modal-content">
        {{-- Action form sudah benar mengarah ke reject --}}
        <form action="{{ route('atasan.verifikasi.reject', $cuti) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="modal-header">
                <h2 class="modal-title">Alasan Penolakan Cuti</h2>
                <span class="close-button" data-modal="alasanTolakModal">&times;</span>
            </div>
            <div class="modal-body">
                <p class="modal-description">Silakan berikan alasan mengapa permohonan cuti ini ditolak.</p>
                <label for="alasan_penolakan" class="modal-label">Alasan / Catatan</label>
                <textarea id="alasan_penolakan" name="alasan_penolakan" rows="5"
                    placeholder="Masukkan alasan atau catatan..." required class="form-textarea"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost modal-cancel-button"
                    data-modal="alasanTolakModal">Batal</button>
                <button type="submit" class="btn btn-danger-modal">Tolak Cuti</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL PENANGGUHAN (Sesuai Gambar 3 Anda) --}}
<div id="alasanSuspendModal" class="modal">
    <div class="modal-content">
        {{-- Action form sudah benar mengarah ke suspend --}}
        <form action="{{ route('atasan.verifikasi.suspend', $cuti) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="modal-header">
                <h2 class="modal-title">Alasan Penangguhan Cuti</h2>
                <span class="close-button" data-modal="alasanSuspendModal">&times;</span>
            </div>
            <div class="modal-body">
                <p class="modal-description">Silakan berikan alasan mengapa permohonan cuti ini ditangguhkan.</p>
                <label for="alasan_penangguhan" class="modal-label">Alasan / Catatan</label>
                <textarea id="alasan_penangguhan" name="alasan_penangguhan" rows="5"
                    placeholder="Masukkan alasan atau catatan..." required class="form-textarea"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost modal-cancel-button"
                    data-modal="alasanSuspendModal">Batal</button>
                <button type="submit" class="btn btn-warning">Tangguhkan Cuti</button>
            </div>
        </form>
    </div>
</div>

{{-- Seluruh Kode CSS yang Diperlukan --}}
<style>
/* Card Styles (sudah ada) */
.card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
    overflow: hidden;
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
    font-weight: 500;
}

.section-subtitle {
    font-size: 1rem;
    font-weight: 600;
    color: #333;
    margin-top: 1.5rem;
    margin-bottom: 0.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
    gap: 8px;
}

.section-subtitle:first-of-type {
    margin-top: 0;
}

.card-footer {
    background-color: #f8f9fa;
    padding: 1rem 1.25rem;
    border-top: 1px solid #eee;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    align-items: center;
}

.card-footer .btn-sm {
    padding: 6px 14px;
    font-size: 14px;
    min-width: 120px;
    justify-content: center;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.btn-success {
    background-color: #28a745;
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

.btn-secondary {
    background-color: #6c757d;
    color: #fff;
}

.reason-text {
    color: #333;
    font-size: 13px;
    font-weight: 500;
    line-height: 1.6;
    margin-top: 8px;
    padding-left: 5px;
    margin-bottom: 0;
}

.card-footer form {
    margin-bottom: 0;
}

/* Penting agar tombol lurus */

/* CSS untuk Modal (dari kode Anda sebelumnya) */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.5);
}

.modal-content {
    background-color: #fff;
    margin: 10% auto;
    padding: 0;
    border: none;
    width: 90%;
    max-width: 500px;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, .2);
    animation-name: animatetop;
    animation-duration: 0.4s;
}

@keyframes animatetop {
    from {
        top: -300px;
        opacity: 0
    }

    to {
        top: 0;
        opacity: 1
    }
}

.modal-header {
    padding: 24px 24px 16px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #e9ecef;
    /* Added for separation */
}

.modal-title {
    margin: 0;
    font-size: 1.25rem;
    color: #333;
    font-weight: 600;
}

.close-button {
    color: #888;
    font-size: 28px;
    font-weight: normal;
    cursor: pointer;
    line-height: 1;
}

.close-button:hover {
    color: #333;
}

.modal-body {
    padding: 24px;
    /* Adjusted padding */
}

.modal-description {
    font-size: 0.95rem;
    color: #6c757d;
    margin-top: 0;
    margin-bottom: 20px;
}

.modal-label {
    display: block;
    font-weight: 600;
    color: #333;
    font-size: 0.9rem;
    margin-bottom: 8px;
}

.form-textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ced4da;
    border-radius: 6px;
    box-sizing: border-box;
    font-family: inherit;
    font-size: 0.95rem;
    resize: vertical;
    min-height: 120px;
    transition: all 0.2s ease;
}

.form-textarea:focus {
    border-color: #80bdff;
    outline: 0;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #e9ecef;
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    align-items: center;
}

.btn-danger-modal {
    background-color: #dc3545;
    color: #fff;
    padding: 10px 20px;
    font-size: 0.9rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.btn-ghost {
    background-color: transparent;
    border: none;
    color: #555;
    font-weight: 600;
    padding: 10px 20px;
    font-size: 0.9rem;
    cursor: pointer;
    border-radius: 4px;
}

.btn-ghost:hover {
    background-color: #f1f1f1;
}
</style>

{{-- Seluruh Kode JavaScript (CUSTOM MODAL HANDLER) --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tombol untuk membuka modal
    const openTolakModalBtn = document.getElementById('openTolakModal');
    const openSuspendModalBtn = document.getElementById('openSuspendModal');

    // Modal itu sendiri
    const tolakModal = document.getElementById('alasanTolakModal');
    const suspendModal = document.getElementById('alasanSuspendModal');

    // Tombol untuk menutup modal
    const closeButtons = document.querySelectorAll('.close-button');
    const cancelButtons = document.querySelectorAll('.modal-cancel-button');

    // Fungsi untuk membuka modal
    function openModal(modalElement) {
        modalElement.style.display = 'block';
    }

    // Fungsi untuk menutup modal
    function closeModal(modalId) {
        const modalElement = document.getElementById(modalId);
        if (modalElement) {
            modalElement.style.display = 'none';
            // Bersihkan textarea saat modal ditutup (opsional)
            const textarea = modalElement.querySelector('textarea');
            if (textarea) textarea.value = '';
        }
    }

    // Event listener untuk tombol "Tolak"
    if (openTolakModalBtn) {
        openTolakModalBtn.addEventListener('click', function() {
            openModal(tolakModal);
        });
    }

    // Event listener untuk tombol "Ditangguhkan"
    if (openSuspendModalBtn) {
        openSuspendModalBtn.addEventListener('click', function() {
            openModal(suspendModal);
        });
    }

    // Event listener untuk tombol 'x' di header modal
    closeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modalId = this.dataset.modal; // Mengambil ID modal dari data-modal attribute
            closeModal(modalId);
        });
    });

    // Event listener untuk tombol "Batal" di footer modal
    cancelButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modalId = this.dataset.modal; // Mengambil ID modal dari data-modal attribute
            closeModal(modalId);
        });
    });

    // Menutup modal jika klik di luar area modal content
    window.addEventListener('click', function(event) {
        if (event.target == tolakModal) {
            closeModal('alasanTolakModal');
        }
        if (event.target == suspendModal) {
            closeModal('alasanSuspendModal');
        }
    });
});
</script>

@endsection