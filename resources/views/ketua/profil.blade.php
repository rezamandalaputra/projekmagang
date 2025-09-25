@extends('layouts.app')

@section('title', 'Profil Page')
@section('body-class', 'profile-page')


@section('content')
<div class="card profil-card">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show auto-dismiss" role="alert">
        <i class="fa fa-check-circle"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show auto-dismiss" role="alert">
        <i class="fa fa-times-circle"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif


    <div class="card-header profil-card-header">
        <h3 class="mb-0">Profil Ketua</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('profil.update') }}" method="POST">
            @csrf
            @method('PATCH')
            {{-- Data readonly --}}
            <div class="mb-3 row">
                <label class="col-sm-4 col-form-label fw-bold">NIP</label>
                <div class="col-sm-8 pt-2">
                    {{ auth()->user()->nip }}
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-4 col-form-label fw-bold">Nama</label>
                <div class="col-sm-8 pt-2">
                    {{ auth()->user()->nama }}
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-4 col-form-label fw-bold">Jabatan</label>
                <div class="col-sm-8 pt-2">
                    {{ auth()->user()->jabatan }}
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-4 col-form-label fw-bold">Pangkat & Golongan/Ruang</label>
                <div class="col-sm-8 pt-2">
                    {{ auth()->user()->gol_ruang }}
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-4 col-form-label fw-bold">Masa Kerja</label>
                <div class="col-sm-8 pt-2">
                    {{ auth()->user()->masa_kerja }} Tahun
                </div>
            </div>

            {{-- Data bisa diubah --}}
            <div class="mb-3 row">
                <label class="col-sm-4 col-form-label fw-bold">Alamat</label>
                <div class="col-sm-8">
                    <textarea name="alamat" class="form-control" rows="2">{{ auth()->user()->alamat }}</textarea>
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-4 col-form-label fw-bold">No. Telepon</label>
                <div class="col-sm-8">
                    <input type="text" name="telp" class="form-control" value="{{ auth()->user()->no_telp }}">
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-4 col-form-label fw-bold">Password Baru</label>
                <div class="col-sm-8 position-relative">
                    <input type="password" name="password" class="form-control"
                        placeholder="Isi jika ingin ganti password" id="password">
                    <span class="password-toggle position-absolute top-50 end-0 translate-middle-y me-3"
                        style="cursor: pointer;">
                        <i class="fa fa-eye" id="togglePassword"></i>
                    </span>
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-4 col-form-label fw-bold">Konfirmasi Password</label>
                <div class="col-sm-8 position-relative">
                    <input type="password" name="password_confirmation" class="form-control"
                        placeholder="Konfirmasi password baru" id="password_confirmation">
                    <span class="password-toggle position-absolute top-50 end-0 translate-middle-y me-3"
                        style="cursor: pointer;">
                        <i class="fa fa-eye" id="togglePasswordConfirmation"></i>
                    </span>
                </div>
            </div>


            <div class="text-end">
                <button type="submit" class="btn btn-success px-4">Simpan</button>
            </div>
        </form>
    </div>
</div>
<style>
/* Container utama */
.main-content {
    padding: 15px 10px;
    max-width: 1200px;
    margin: 0 auto;
}

/* Spasi kontainer profil */
.profil-container {
    margin-top: 50px;
}


/* Card styling */
.profil-card {
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    border-radius: 8px;
    overflow: hidden;
}

/* Header card */
.profil-card-header {
    background-color: #d32f2f;
    /* merah tua */
    color: #fff;
    padding: 15px 20px;
}

/* Label data */
.label {
    font-weight: 600;
    color: #333;
}

/* Nilai data */
.value {
    color: #555;
}

/* Tombol di bagian bawah */
.form-actions {
    text-align: right;
    margin-top: 20px;
}
</style>
@endsection
<script>
// Auto close alert setelah 3 detik (3000 ms)
setTimeout(function() {
    let alerts = document.querySelectorAll('.auto-dismiss');
    alerts.forEach(function(alert) {
        let bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 3000);

document.addEventListener("DOMContentLoaded", function() {
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    togglePassword.addEventListener('click', function() {
        // Toggle tipe input
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        // Toggle ikon
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });

    const togglePasswordConfirmation = document.getElementById('togglePasswordConfirmation');
    const passwordConfirmation = document.getElementById('password_confirmation');

    togglePasswordConfirmation.addEventListener('click', function() {
        const type = passwordConfirmation.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordConfirmation.setAttribute('type', type);

        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
});
</script>