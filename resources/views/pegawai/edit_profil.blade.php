@extends('layouts.pegawai')

@section('title', 'Edit Profil')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">
            <i class="fa-solid fa-user-pen"></i> Edit Profil Saya
        </h2>
    </div>
    <div class="card-body">
        <form action="{{ route('pegawai.profil.update') }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="form-grid">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-icon">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <input type="text" id="nama" name="nama" class="form-control readonly"
                            value="{{ old('nama', $user->nama) }}" placeholder="Nama tidak dapat diubah" readonly>
                    </div>
                    <small class="form-text">
                        <i class="fa-solid fa-info-circle"></i> Nama tidak dapat diubah.
                    </small>
                </div>

                <div class="form-group">
                    <label for="nip">NIP</label>
                    <div class="input-group">
                        <span class="input-group-icon">
                            <i class="fa-solid fa-id-card"></i>
                        </span>
                        <input type="text" id="nip" name="nip" class="form-control readonly"
                            value="{{ old('nip', $user->nip) }}" placeholder="NIP tidak dapat diubah" readonly>
                    </div>
                    <small class="form-text">
                        <i class="fa-solid fa-info-circle"></i> NIP tidak dapat diubah.
                    </small>
                </div>

                <div class="form-group">
                    <label for="no_telp">No. Telepon</label>
                    <div class="input-group">
                        <span class="input-group-icon">
                            <i class="fa-solid fa-phone"></i>
                        </span>
                        <input type="text" id="no_telp" name="no_telp" class="form-control"
                            value="{{ old('no_telp', $user->no_telp) }}" placeholder="Masukkan nomor telepon">
                    </div>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <div class="input-group">
                        <span class="input-group-icon textarea-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </span>
                        <textarea id="alamat" name="alamat" rows="1" class="form-control textarea-with-icon"
                            placeholder="Masukkan alamat lengkap">{{ old('alamat', $user->alamat) }}</textarea>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password Baru</label>
                    <div class="input-group">
                        <span class="input-group-icon">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Isi jika ingin ganti password" minlength="8">
                        <span class="input-group-toggle" onclick="togglePassword('password')">
                            <i class="fa-solid fa-eye" id="password-toggle"></i>
                        </span>
                    </div>
                    <small class="form-text password-help" id="password-help">
                        <i class="fa-solid fa-info-circle"></i> Password minimal 8 karakter.
                    </small>
                    <div class="password-strength" id="password-strength">
                        <div class="password-strength-bar" id="password-strength-bar"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <div class="input-group">
                        <span class="input-group-icon">
                            <i class="fa-solid fa-lock-open"></i>
                        </span>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-control" placeholder="Konfirmasi password baru">
                        <span class="input-group-toggle" onclick="togglePassword('password_confirmation')">
                            <i class="fa-solid fa-eye" id="password_confirmation-toggle"></i>
                        </span>
                    </div>
                    <small class="form-text confirmation-help" id="confirmation-help" style="display: none;">
                        <i class="fa-solid fa-times-circle text-danger"></i> Password tidak cocok.
                    </small>
                    <small class="form-text confirmation-match" id="confirmation-match" style="display: none;">
                        <i class="fa-solid fa-check-circle text-success"></i> Password cocok.
                    </small>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('pegawai.dashboard') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="fa-solid fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* Card Styling */
.card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
    border: none;
    overflow: hidden;
    margin: 10px auto;
    max-width: 1100px;
}

.card-header {
    background: white;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #dee2e6;
}

.card-title {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.card-body {
    padding: 1.5rem;
}

/* Form Grid Layout (DIPERBAIKI) */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    column-gap: 1.5rem;
    /* Jarak antar kolom */
    row-gap: 1.25rem;
    /* Jarak antar baris ditambahkan */
}

/* Form Group Styling */
.form-group {
    animation: fadeInUp 0.6s ease;
    display: flex;
    flex-direction: column;
}

.form-group label {
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #495057;
    font-size: 0.85rem;
}

/* Input Group Styling */
.input-group {
    position: relative;
    display: flex;
    flex-wrap: wrap;
    align-items: stretch;
    width: 100%;
}

.input-group-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #9fa6b2;
    z-index: 3;
    pointer-events: none;
}

.input-group-icon.textarea-icon {
    top: 0.8rem;
    /* Posisi dinaikkan */
    transform: translateY(0);
}


.input-group-toggle {
    position: absolute;
    right: 5px;
    /* Diberi jarak dari tepi */
    top: 50%;
    transform: translateY(-50%);
    /* Posisi di tengah vertikal */
    width: 35px;
    height: 70%;
    /* Tinggi disesuaikan agar tidak mepet */
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: transparent;
    border: none;
    color: #9fa6b2;
    cursor: pointer;
    transition: color 0.2s ease;
    z-index: 3;
}

.input-group-toggle:hover {
    color: #495057;
}

/* Form Control Styling */
.form-control {
    position: relative;
    flex: 1 1 auto;
    width: 1%;
    min-width: 0;
    display: block;
    padding: 0.6rem 0.8rem 0.6rem 45px;
    font-size: 0.85rem;
    font-weight: 400;
    line-height: 1.4;
    color: #495057;
    background-color: #fff;
    border: 1px solid #ced4da;
    border-radius: 6px;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-control:focus {
    color: #495057;
    background-color: #fff;
    border-color: #28a745;
    outline: 0;
    box-shadow: 0 0 0 0.15rem rgba(40, 167, 69, 0.2);
}

.form-control.readonly {
    background-color: #f8f9fa;
    cursor: not-allowed;
}

.form-control.textarea-with-icon {
    padding-top: 0.8rem;
    resize: vertical;
    /* Tetap bisa di-resize ke bawah */
    min-height: 38px;
    /* Tinggi disamakan dengan input lain */
}

.form-control[type="password"] {
    padding-right: 50px;
}

/* Form Text Helper */
.form-text {
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 0.4rem;
    font-size: 0.75rem;
    color: #6c757d;
}

.text-danger {
    color: #dc3545 !important;
}

.text-success {
    color: #28a745 !important;
}

/* Password Strength Indicator */
.password-strength {
    margin-top: 0.5rem;
    height: 4px;
    background-color: #e9ecef;
    border-radius: 2px;
    overflow: hidden;
    display: none;
}

.password-strength-bar {
    height: 100%;
    width: 0%;
    transition: all 0.3s ease;
    border-radius: 2px;
}

.password-strength-bar.weak {
    background-color: #dc3545;
}

.password-strength-bar.medium {
    background-color: #fd7e14;
}

.password-strength-bar.strong {
    background-color: #28a745;
}

/* Form Actions */
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 0.8rem;
    margin-top: 1rem;
    padding-top: 1.25rem;
    border-top: 1px solid #e9ecef;
}

/* Button Styling */
.btn {
    padding: 0.6rem 1.5rem;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

.btn-secondary {
    background-color: #6c757d;
    color: #fff;
}

.btn-secondary:hover {
    background-color: #5a6268;
}

.btn-success {
    background-color: #28a745;
    color: #fff;
}

.btn-success:hover {
    background-color: #218838;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
        row-gap: 1rem;
    }

    .card-body {
        padding: 1rem;
    }

    .form-actions {
        flex-direction: column-reverse;
        gap: 0.6rem;
    }

    .btn {
        width: 100%;
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const toggle = document.getElementById(fieldId + '-toggle');
    if (field.type === 'password') {
        field.type = 'text';
        toggle.classList.remove('fa-eye');
        toggle.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        toggle.classList.remove('fa-eye-slash');
        toggle.classList.add('fa-eye');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const confirmationInput = document.getElementById('password_confirmation');
    const passwordHelp = document.getElementById('password-help');
    const passwordStrength = document.getElementById('password-strength');
    const passwordStrengthBar = document.getElementById('password-strength-bar');
    const confirmationHelp = document.getElementById('confirmation-help');
    const confirmationMatch = document.getElementById('confirmation-match');

    function checkPasswordStrength(password) {
        let strength = 0;
        if (password.length >= 8) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;

        if (password.length > 0 && password.length < 8) return {
            strength: 25,
            level: 'weak',
            feedback: 'Minimal 8 karakter.'
        };
        if (strength <= 2) return {
            strength: 50,
            level: 'weak',
            feedback: 'Password lemah.'
        };
        if (strength === 3) return {
            strength: 75,
            level: 'medium',
            feedback: 'Password sedang.'
        };
        if (strength >= 4) return {
            strength: 100,
            level: 'strong',
            feedback: 'Password kuat!'
        };
        return {
            strength: 0,
            level: 'none',
            feedback: 'Password minimal 8 karakter.'
        };
    }

    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const result = checkPasswordStrength(password);

            passwordHelp.innerHTML = `<i class="fa-solid fa-info-circle"></i> ${result.feedback}`;
            passwordHelp.className = `form-text password-help ${result.level}`;

            if (password.length > 0) {
                passwordStrength.style.display = 'block';
                passwordStrengthBar.style.width = result.strength + '%';
                passwordStrengthBar.className = `password-strength-bar ${result.level}`;
            } else {
                passwordStrength.style.display = 'none';
            }
            if (confirmationInput.value) checkPasswordMatch();
        });
    }

    function checkPasswordMatch() {
        if (!confirmationInput) return;
        const password = passwordInput.value;
        const confirmation = confirmationInput.value;

        if (confirmation.length === 0 && password.length === 0) {
            confirmationHelp.style.display = 'none';
            confirmationMatch.style.display = 'none';
            return;
        }

        if (password === confirmation && password.length > 0) {
            confirmationHelp.style.display = 'none';
            confirmationMatch.style.display = 'flex';
        } else {
            confirmationHelp.style.display = 'flex';
            confirmationMatch.style.display = 'none';
        }
    }

    if (confirmationInput) {
        confirmationInput.addEventListener('input', checkPasswordMatch);
    }
});
</script>
@endsection