@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">
            <i class="fa-solid fa-user-pen"></i> Edit Profil Saya
        </h2>
    </div>
    <div class="card-body">
    <form action="{{ route('profil.update') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="name">
                        <i class=""></i> Nama Lengkap
                    </label>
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
                    <label for="nip">
                        <i class=""></i> NIP
                    </label>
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
                    <label for="no_telp">
                        <i class=""></i> No. Telepon
                    </label>
                    <div class="input-group">
                        <span class="input-group-icon">
                            <i class="fa-solid fa-phone"></i>
                        </span>
                        <input type="text" id="no_telp" name="no_telp" class="form-control"
                            value="{{ old('no_telp', $user->no_telp) }}" placeholder="Masukkan nomor telepon">
                    </div>
                </div>

                <div class="form-group">
                    <label for="alamat">
                        <i class=""></i> Alamat
                    </label>
                    <div class="input-group">
                        <span class="input-group-icon textarea-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </span>
                        <textarea id="alamat" name="alamat" rows="3" class="form-control textarea-with-icon"
                            placeholder="Masukkan alamat lengkap">{{ old('alamat', $user->alamat) }}</textarea>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">
                        <i class=""></i> Password Baru
                    </label>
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
                    <label for="password_confirmation">
                        <i class=""></i> Konfirmasi Password Baru
                    </label>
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
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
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
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: none;
    overflow: hidden;
}

.card-header {
    padding: 1.5rem;
    border-bottom: none;
}

.card-title {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
}

.card-body {
    padding: 2rem;
}

/* Form Grid Layout */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 2rem;
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
}

/* Form Group Styling */
.form-group {
    margin-bottom: 0;
}

.form-group label {
    font-weight: 600;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    gap: 8px;
    color: #495057;
    font-size: 0.95rem;
}

.form-group label i {
    color: #6c757d;
    font-size: 1rem;
}

/* Input Group Styling */
.input-group {
    position: relative;
    display: flex;
    align-items: stretch;
}

.input-group-icon {
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f8f9fa;
    border: 1px solid #ced4da;
    border-right: none;
    border-radius: 8px 0 0 8px;
    color: #6c757d;
    z-index: 2;
}

.input-group-icon.textarea-icon {
    align-items: flex-start;
    padding-top: 0.75rem;
}

.input-group-toggle {
    position: absolute;
    right: 0;
    top: 0;
    bottom: 0;
    width: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f8f9fa;
    border: 1px solid #ced4da;
    border-left: none;
    border-radius: 0 8px 8px 0;
    color: #6c757d;
    cursor: pointer;
    transition: all 0.3s ease;
    z-index: 2;
}

.input-group-toggle:hover {
    background-color: #e9ecef;
    color: #495057;
}

/* Form Control Styling */
.form-control {
    display: block;
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 50px;
    font-size: 0.95rem;
    font-weight: 400;
    line-height: 1.5;
    color: #495057;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    border-radius: 8px;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-control:focus {
    color: #495057;
    background-color: #fff;
    border-color: #80bdff;
    outline: 0;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.form-control.readonly {
    background-color: #f8f9fa;
    opacity: 1;
    cursor: not-allowed;
}

.form-control.textarea-with-icon {
    padding-left: 50px;
    resize: vertical;
    min-height: 80px;
}

/* Password input with toggle */
.form-control[type="password"] {
    padding-right: 50px;
}

/* Form Text */
.form-text {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 0.5rem;
    font-size: 0.85rem;
    color: #6c757d;
}

.form-text i {
    font-size: 0.8rem;
}

.form-text.password-help {
    color: #6c757d;
}

.form-text.password-help.weak {
    color: #dc3545;
}

.form-text.password-help.medium {
    color: #fd7e14;
}

.form-text.password-help.strong {
    color: #28a745;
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
    align-items: center;
    gap: 1rem;
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 2px solid #f8f9fa;
}

@media (max-width: 768px) {
    .form-actions {
        flex-direction: column;
        gap: 0.75rem;
    }
}

/* Button Styling */
.btn {
    padding: 0.75rem 2rem;
    font-size: 0.95rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    min-width: 140px;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.btn-secondary {
    background-color: #6c757d;
    color: #fff;
}

.btn-secondary:hover {
    background-color: #5a6268;
}

.btn-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: #fff;
}

.btn-success:hover {
    background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
}

/* Animation for form elements */
.form-group {
    animation: fadeInUp 0.6s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive adjustments */
@media (max-width: 576px) {
    .card-body {
        padding: 1.5rem;
    }

    .btn {
        width: 100%;
        min-width: auto;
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

// Password validation and strength checker
function checkPasswordStrength(password) {
    let strength = 0;
    let feedback = '';

    if (password.length >= 8) strength += 1;
    if (/[a-z]/.test(password)) strength += 1;
    if (/[A-Z]/.test(password)) strength += 1;
    if (/[0-9]/.test(password)) strength += 1;
    if (/[^A-Za-z0-9]/.test(password)) strength += 1;

    if (password.length === 0) {
        return {
            strength: 0,
            feedback: 'Password minimal 8 karakter.',
            level: 'none'
        };
    }

    if (password.length < 8) {
        return {
            strength: 20,
            feedback: `Password terlalu pendek. Minimal 8 karakter. (${password.length}/8)`,
            level: 'weak'
        };
    }

    if (strength <= 2) {
        feedback = 'Password lemah. Gunakan kombinasi huruf, angka dan simbol.';
        return {
            strength: 40,
            feedback,
            level: 'weak'
        };
    } else if (strength <= 3) {
        feedback = 'Password sedang. Tambahkan karakter khusus untuk lebih kuat.';
        return {
            strength: 70,
            feedback,
            level: 'medium'
        };
    } else {
        feedback = 'Password kuat! Aman digunakan.';
        return {
            strength: 100,
            feedback,
            level: 'strong'
        };
    }
}

// Add form validation feedback
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const inputs = form.querySelectorAll('.form-control:not(.readonly)');
    const passwordInput = document.getElementById('password');
    const confirmationInput = document.getElementById('password_confirmation');
    const passwordHelp = document.getElementById('password-help');
    const passwordStrength = document.getElementById('password-strength');
    const passwordStrengthBar = document.getElementById('password-strength-bar');
    const confirmationHelp = document.getElementById('confirmation-help');
    const confirmationMatch = document.getElementById('confirmation-match');

    // Password strength validation
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        const result = checkPasswordStrength(password);

        // Update help text
        passwordHelp.innerHTML = `<i class="fa-solid fa-info-circle"></i> ${result.feedback}`;
        passwordHelp.className = `form-text password-help ${result.level}`;

        // Show/hide strength bar
        if (password.length > 0) {
            passwordStrength.style.display = 'block';
            passwordStrengthBar.style.width = result.strength + '%';
            passwordStrengthBar.className = `password-strength-bar ${result.level}`;
        } else {
            passwordStrength.style.display = 'none';
        }

        // Check confirmation match if confirmation has value
        if (confirmationInput.value) {
            checkPasswordMatch();
        }

        // Remove invalid class if password is valid
        if (password.length >= 8) {
            this.classList.remove('is-invalid');
        }
    });

    // Password confirmation validation
    function checkPasswordMatch() {
        const password = passwordInput.value;
        const confirmation = confirmationInput.value;

        if (confirmation.length === 0) {
            confirmationHelp.style.display = 'none';
            confirmationMatch.style.display = 'none';
            return;
        }

        if (password === confirmation && password.length >= 8) {
            confirmationHelp.style.display = 'none';
            confirmationMatch.style.display = 'flex';
            confirmationInput.classList.remove('is-invalid');
        } else {
            confirmationHelp.style.display = 'flex';
            confirmationMatch.style.display = 'none';
            if (confirmation.length > 0) {
                confirmationInput.classList.add('is-invalid');
            }
        }
    }

    confirmationInput.addEventListener('input', checkPasswordMatch);

    // General form validation
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.hasAttribute('required') && !this.value) {
                this.classList.add('is-invalid');
            } else if (this.id === 'password' && this.value && this.value.length < 8) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });

        input.addEventListener('input', function() {
            if (this.id !== 'password' && this.id !== 'password_confirmation') {
                this.classList.remove('is-invalid');
            }
        });
    });

    // Form submission validation
    form.addEventListener('submit', function(e) {
        let isValid = true;

        // Check password if it's filled
        if (passwordInput.value && passwordInput.value.length < 8) {
            passwordInput.classList.add('is-invalid');
            isValid = false;
            alert('Password minimal 8 karakter!');
        }

        // Check password confirmation if password is filled
        if (passwordInput.value && confirmationInput.value !== passwordInput.value) {
            confirmationInput.classList.add('is-invalid');
            isValid = false;
            alert('Konfirmasi password tidak cocok!');
        }

        if (!isValid) {
            e.preventDefault();
        }
    });
});
</script>
@endsection