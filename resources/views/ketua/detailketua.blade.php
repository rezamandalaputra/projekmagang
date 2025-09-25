@extends('layouts.app')

@section('title', 'Detail Verifikasi Cuti')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-file-alt"></i> Detail Pengajuan Cuti</h2>
    </div>
    <div class="card-body" style="padding: 2rem;">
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
                <div class="profile-label">Pangkat dan Gol/Ruang</div>
                <div class="profile-value">{{ $cuti->user->gol_ruang ?? '-' }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">Jabatan</div>
                <div class="profile-value">{{ $cuti->user->jabatan ?? '-' }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">Masa Kerja</div>
                <div class="profile-value">
                    {{ isset($cuti->user->masa_kerja) ? $cuti->user->masa_kerja . ' Tahun' : '-' }}</div>
            </div>
            <div class="profile-row">
                <div class="profile-label">No. Telepon</div>
                <div class="profile-value">{{ $cuti->user->no_telp ?? '-' }}</div>
            </div>
            <div class="profile-row full-width">
                <div class="profile-label">Alamat</div>
                <div class="profile-value">{{ $cuti->user->alamat ?? '-' }}</div>
            </div>
        </div>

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
                <div class="profile-value">
                    {{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d M Y') }} s/d
                    {{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d M Y') }}
                </div>
            </div>
            <div class="profile-row">
                <div class="profile-label">Lama Cuti</div>
                <div class="profile-value">
                    {{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->diffInDays($cuti->tanggal_selesai) + 1 }} Hari</div>
            </div>
        </div>

        <h3 class="section-subtitle"><i class="fa-solid fa-comment-dots"></i> Alasan Pengajuan Cuti</h3>
        <p class="reason-text">{{ $cuti->alasan }}</p>
    </div>

    <div class="card-footer">
        <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>

        {{-- Tombol Tolak --}}
        <button type="button" class="btn btn-danger btn-sm" id="tombolTolak">
            <i class="fa-solid fa-times-circle"></i> Tolak
        </button>

        {{-- Tombol Ditangguhkan --}}

        <button type="button" class="btn btn-warning btn-sm" id="tombolSuspend">
            <i class="fa-solid fa-pause-circle"></i> Ditangguhkan
        </button>

        {{-- Tombol Setujui --}}
        <form action="{{ route('detailcuti.ketua.approve', $cuti) }}" method="POST" style="display:inline;"
            onsubmit="return confirm('Anda yakin ingin MENYETUJUI pengajuan ini?');">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-success btn-sm">
                <i class="fa-solid fa-check-circle"></i> Setujui
            </button>
        </form>
    </div>
</div>

{{-- MODAL PENOLAKAN --}}
<div id="alasanTolakModal" class="modal">
    <div class="modal-content">
        <form action="{{ route('detailcuti.ketua.reject', $cuti) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="modal-header">
                <h2 class="modal-title">Alasan Penolakan Cuti</h2>
                <span class="close-button">&times;</span>
            </div>
            <div class="modal-body">
                <p class="modal-description">Silakan berikan alasan mengapa permohonan cuti ini ditolak.</p>
                <label for="alasan_penolakan" class="modal-label">Alasan / Catatan</label>
                <textarea id="alasan_penolakan" name="alasan_penolakan" rows="5"
                    placeholder="Masukkan alasan atau catatan..." required class="form-textarea"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost modal-cancel-button">Batal</button>
                <button type="submit" class="btn btn-danger">Tolak Cuti</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL PENANGGUHAN --}}
<div id="alasanSuspendModal" class="modal">
    <div class="modal-content">
        {{-- BENAR --}}
        <form action="{{ route('detailcuti.ketua.suspend', $cuti) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="modal-header">
                <h2 class="modal-title">Alasan Penangguhan Cuti</h2>
                <span class="close-button">&times;</span>
            </div>
            <div class="modal-body">
                <p class="modal-description">Silakan berikan alasan mengapa permohonan cuti ini ditangguhkan.</p>
                <label for="alasan_penangguhan" class="modal-label">Alasan / Catatan</label>
                <textarea id="alasan_penangguhan" name="alasan_penangguhan" rows="5"
                    placeholder="Masukkan alasan atau catatan..." required class="form-textarea"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost modal-cancel-button">Batal</button>
                <button type="submit" class="btn btn-warning">Tangguhkan Cuti</button>
            </div>
        </form>
    </div>
</div>
<style>
.main-content {
    padding: 15px 10px;
    max-width: 1200px;
    margin: 0 auto;
}

.card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
    overflow: hidden;
}

.card-header {
    display: flex;
    background-color: #ffffff;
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

.profile-row.full-width {
    grid-column: 1 / -1;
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

.card-footer .btn {
    padding: 8px 16px;
    /* tinggi & lebar tombol seragam */
    font-size: 14px;
    /* ukuran teks seragam */
    border-radius: 6px;
    /* sudut seragam */
    min-width: 120px;
    /* lebar minimal */
    text-align: center;
    justify-content: center;
    color: #fff !important;
    /* warna tulisan putih */
}

.card-footer {
    background-color: #ffffff !important;
    /* hanya ubah background footer */
    border-top: 1px solid #dee2e6;
    text-align: right;
    /* garis atas tetap rapi */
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

/* --- CSS KHUSUS UNTUK MODAL AGAR 100% MIRIP GAMBAR --- */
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
    border-bottom: none;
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
    padding: 0 24px 24px 24px;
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

.btn-danger {
    padding: 10px 20px;
    font-size: 0.9rem;
}

.btn-ghost {
    background-color: transparent;
    border: none;
    color: #555;
    font-weight: 600;
    padding: 10px 20px;
    font-size: 0.9rem;
}

.btn-ghost:hover {
    background-color: #f1f1f1;
}

#tombolSuspend {
    background: #e89b00;
    /* orange muda → orange tua */
    border: none;
    color: #fff !important;
    font-weight: 600;
    transition: 0.3s ease-in-out;
}

#tombolSuspend:hover {
    background: #d49922;
    /* hover lebih gelap */
    transform: scale(1.05);
    /* efek membesar saat hover */
}
</style>

{{-- SCRIPT LENGKAP UNTUK MODAL --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modal Tolak
    const modalTolak = document.getElementById("alasanTolakModal");
    const btnTolak = document.getElementById("tombolTolak");

    // Modal Suspend
    const modalSuspend = document.getElementById("alasanSuspendModal");
    const btnSuspend = document.getElementById("tombolSuspend");

    function setupModal(modal, btn) {
        const closeButton = modal.querySelector(".close-button");
        const cancelButton = modal.querySelector(".modal-cancel-button");

        btn.onclick = function() {
            modal.style.display = "block";
        }
        closeButton.onclick = function() {
            modal.style.display = "none";
        }
        cancelButton.onclick = function() {
            modal.style.display = "none";
        }
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    }

    if (modalTolak && btnTolak) setupModal(modalTolak, btnTolak);
    if (modalSuspend && btnSuspend) setupModal(modalSuspend, btnSuspend);
});
</script>
@endsection