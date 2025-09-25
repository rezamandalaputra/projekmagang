@extends('layouts.petugas')

@section('title', 'Tinjau Pengajuan Cuti')

@section('content')

{{-- [PERBAIKAN] Seluruh card dibungkus dalam satu form --}}
<form action="" method="POST" id="verificationForm">
    @csrf
    @method('PATCH')

    {{-- Input tersembunyi untuk menyimpan alasan penolakan --}}
    <input type="hidden" name="alasan_penolakan" id="alasanPenolakanInput">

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
            </div>

            {{-- Rincian Cuti --}}
            <h3 class="section-subtitle"><i class="fa-solid fa-calendar-day"></i> Rincian Cuti</h3>
            <div class="profile-grid">
                <div class="profile-row">
                    <div class="profile-label">Jenis Cuti</div>
                    <div class="profile-value">{{ ucwords(str_replace('_', ' ', $cuti->jenis_cuti)) }}</div>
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
                <div class="profile-row full-width">
                    <div class="profile-label">Alasan</div>
                    <div class="profile-value">{{ $cuti->alasan }}</div>
                </div>
            </div>

            {{-- [PERUBAHAN] Input Nomor Surat sekarang ditampilkan langsung --}}
            <h3 class="section-subtitle"><i class="fa-solid fa-stamp"></i> Verifikasi Petugas</h3>
            <div class="form-group">
                <label for="nomor_surat" class="form-label">Nomor Surat Persetujuan</label>
                <input type="text" name="nomor_surat" id="nomor_surat" class="form-control"
                    placeholder="Masukkan nomor surat...">
                <small class="form-text">Input ini wajib diisi jika Anda menekan tombol "Setujui".</small>
            </div>
        </div>

        {{-- Bagian Tombol Aksi --}}
        <div class="card-footer">
            <a href="{{ route('petugas.verifikasi_index') }}" class="btn btn-secondary btn-sm"><i
                    class="fa-solid fa-arrow-left"></i> Kembali</a>
            <button type="button" class="btn btn-danger btn-sm" id="tombolTolak"><i
                    class="fa-solid fa-times-circle"></i> Tolak</button>
            <button type="button" class="btn btn-success btn-sm" id="tombolSetuju"><i
                    class="fa-solid fa-check-circle"></i> Setujui</button>
        </div>
    </div>
</form>

{{-- Kode CSS (Termasuk class untuk form) --}}
<style>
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
    font-size: 13px;
    font-weight: 500;
}

.section-subtitle {
    font-size: 1rem;
    font-weight: 600;
    margin-top: 1.5rem;
    margin-bottom: 0.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
    gap: 8px;
}

.card-footer {
    background-color: #f8f9fa;
    padding: 1rem 1.25rem;
    border-top: 1px solid #eee;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.card-footer .btn-sm {
    padding: 6px 14px;
    font-size: 14px;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    cursor: pointer;
    border: none;
}

.btn-success {
    background-color: #28a745;
    color: #fff;
}

.btn-danger {
    background-color: #dc3545;
    color: #fff;
}

.btn-secondary {
    background-color: #6c757d;
    color: #fff;
}

.form-group {
    margin-top: 1rem;
}

.form-label {
    display: block;
    margin-bottom: .5rem;
    font-weight: 600;
}

.form-control {
    display: block;
    width: 100%;
    padding: .375rem .75rem;
    font-size: 1rem;
    line-height: 1.5;
    color: #495057;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    border-radius: .25rem;
    transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
}

.form-text {
    font-size: 80%;
    color: #6c757d;
}
</style>

{{-- Kode JavaScript (Diperbarui untuk alur baru) --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const verificationForm = document.getElementById('verificationForm');
    const nomorSuratInput = document.getElementById('nomor_surat');
    const alasanPenolakanInput = document.getElementById('alasanPenolakanInput');

    const tombolSetuju = document.getElementById('tombolSetuju');
    const tombolTolak = document.getElementById('tombolTolak');

    tombolSetuju.addEventListener('click', function(e) {
        e.preventDefault();

        // Validasi nomor surat di frontend sebelum kirim
        if (nomorSuratInput.value.trim() === '') {
            Swal.fire({
                icon: 'error',
                title: 'Input Wajib Diisi',
                text: 'Nomor surat persetujuan tidak boleh kosong!',
            });
            return;
        }

        Swal.fire({
            title: 'Anda yakin ingin menyetujui?',
            text: "Pengajuan akan diteruskan ke Atasan.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Setujui!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                verificationForm.action =
                "{{ route('petugas.verifikasi.approve', $cuti->id) }}";
                verificationForm.submit();
            }
        });
    });

    tombolTolak.addEventListener('click', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Tolak Pengajuan Cuti?',
            input: 'textarea',
            inputLabel: 'Alasan Penolakan',
            inputPlaceholder: 'Ketik alasan penolakan di sini...',
            showCancelButton: true,
            confirmButtonText: 'Ya, Tolak!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545',
            inputValidator: (value) => {
                if (!value) {
                    return 'Anda harus mengisi alasan penolakan!'
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                alasanPenolakanInput.value = result.value;
                verificationForm.action = "{{ route('petugas.verifikasi.reject', $cuti->id) }}";
                verificationForm.submit();
            }
        });
    });
});
</script>

@endsection