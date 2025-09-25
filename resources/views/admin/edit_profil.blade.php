@extends('layouts.admin')

@section('title', 'Edit Profil')

@section('content')
<div class="card edit-profile-card">
    <div class="page-header">
        <h2 class="page-title">
            <i class="fas fa-user-edit me-2"></i>
            Edit Profil Admin
        </h2>
    </div>
    
    <div class="card-body">
        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <form action="{{ route('admin.profil.update') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-wrapper">
                    <i class="fas fa-at input-icon"></i>
                    <input type="text" id="username" name="username" class="form-control has-icon-left"
                        value="{{ old('username', $admin->username) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password Baru</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="password" name="password"
                        class="form-control has-icon-left has-icon-right" placeholder="Isi jika ingin ganti password">
                    <i class="fas fa-eye toggle-password input-icon-right" data-target="password"></i>
                </div>
                <small class="form-text">Kosongkan jika tidak ingin mengubah password</small>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        class="form-control has-icon-left has-icon-right" placeholder="Konfirmasi password baru">
                    <i class="fas fa-eye toggle-password input-icon-right" data-target="password_confirmation"></i>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.alert {
    padding: 1rem;
    margin-bottom: 1rem;
    border: 1px solid transparent;
    border-radius: .25rem
}

.alert-success {
    color: #0f5132;
    background-color: #d1e7dd;
    border-color: #badbcc
}

.edit-profile-card {
    border: none;
    box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, .08);
    border-radius: .5rem;
    overflow: hidden;
}

.page-header {
    padding: 1rem 1.5rem;
    background: transparent;
    border-bottom: 1px solid #e9ecef;
    margin-bottom: 0;
}

.page-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #333;
    margin: 0;
    display: flex;
    align-items: center;
}

.page-title i {
    color: #d32f2f;
    font-size: 1.2rem;
    margin-right: 0.75rem;
}

.card-body {
    padding: 1.5rem;
}

.form-group {
    margin-bottom: 1.25rem;
    position: relative;
}

.form-group label {
    font-weight: 600;
    color: #555;
    margin-bottom: .4rem;
    display: block;
    font-size: 0.9rem;
}

.input-wrapper {
    position: relative;
    display: block;
    width: 100%;
    max-width: 100%;
}

.input-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 1rem;
    z-index: 2;
    pointer-events: none;
    width: 16px;
    text-align: center;
}

.input-icon-right {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 1rem;
    z-index: 2;
    cursor: pointer;
    pointer-events: auto;
    transition: color 0.3s ease;
    width: 16px;
    text-align: center;
}

.input-icon-right:hover {
    color: #d32f2f;
}

.form-control {
    display: block;
    width: 100%;
    padding: .5rem .75rem;
    font-size: 0.9rem;
    line-height: 1.5;
    border: 1px solid #ced4da;
    border-radius: .25rem;
    background-color: #fff;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
    height: 2.25rem;
    box-sizing: border-box;
}

.form-control.has-icon-left {
    padding-left: 2.25rem;
}

.form-control.has-icon-right {
    padding-right: 2.25rem;
}

.form-control:focus {
    outline: none;
    border-color: #d32f2f;
    box-shadow: 0 0 0 2px rgba(211, 47, 47, 0.25);
}

.form-text {
    font-size: 0.8rem;
    color: #6c757d;
    margin-top: 0.25rem;
    display: block;
}

.form-actions {
    text-align: right;
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid #e9ecef;
}

.btn {
    padding: .5rem 1rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: .25rem;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.9rem;
    min-width: 100px;
}

.btn i {
    font-size: 0.9rem;
    margin-right: 0.5rem;
}

.btn-secondary {
    background-color: #6c757d;
    color: #fff;
    margin-right: 10px;
}

.btn-secondary:hover {
    background-color: #5a6268;
}

.btn-success {
    background-color: #198754;
    color: #fff;
}

.btn-success:hover {
    background-color: #157347;
}

@media (max-width: 576px) {
    .card-body {
        padding: 1rem;
    }

    .form-actions {
        text-align: center;
    }

    .btn {
        width: 100%;
        margin-bottom: 0.5rem;
    }

    .btn-secondary {
        margin-right: 0;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(function(toggle) {
        toggle.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const passwordInput = document.getElementById(targetId);

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            }
        });
    });

    // Password confirmation validation
    const password = document.getElementById('password');
    const passwordConfirmation = document.getElementById('password_confirmation');

    function validatePasswordMatch() {
        if (password.value && passwordConfirmation.value) {
            if (password.value !== passwordConfirmation.value) {
                passwordConfirmation.setCustomValidity('Password tidak cocok');
                passwordConfirmation.style.borderColor = '#dc3545';
            } else {
                passwordConfirmation.setCustomValidity('');
                passwordConfirmation.style.borderColor = '#28a745';
            }
        } else {
            passwordConfirmation.setCustomValidity('');
            passwordConfirmation.style.borderColor = '#ced4da';
        }
    }

    password.addEventListener('input', validatePasswordMatch);
    passwordConfirmation.addEventListener('input', validatePasswordMatch);
});
</script>
@endsection