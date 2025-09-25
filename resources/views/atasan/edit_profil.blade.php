@extends('layouts.atasan')

@section('title', 'Edit Profil Atasan')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-user-edit"></i> Edit Profil Saya</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('atasan.profil.update') }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="edit-profile-grid">
                {{-- Nama Lengkap --}}
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" readonly>
                    </div>
                    <small><i class="fa-solid fa-info-circle"></i> Nama tidak dapat diubah.</small>
                </div>

                {{-- NIP --}}
                <div class="form-group">
                    <label for="nip">NIP</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-id-card"></i>
                        <input type="text" id="nip" name="nip" value="{{ old('nip', $user->nip) }}" readonly>
                    </div>
                    <small><i class="fa-solid fa-info-circle"></i> NIP tidak dapat diubah.</small>
                </div>

                {{-- Pangkat dan Gol/Ruang --}}
                <div class="form-group">
                    <label for="gol_ruang">Pangkat dan Gol/Ruang</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-star"></i>
                        <input type="text" id="gol_ruang" name="gol_ruang"
                            value="{{ old('gol_ruang', $user->gol_ruang) }}" readonly>
                    </div>
                    <small><i class="fa-solid fa-info-circle"></i> Pangkat/Golongan tidak dapat diubah.</small>
                </div>

                {{-- Jabatan --}}
                <div class="form-group">
                    <label for="jabatan">Jabatan</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-user-tie"></i>
                        <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}"
                            readonly>
                    </div>
                    <small><i class="fa-solid fa-info-circle"></i> Jabatan tidak dapat diubah.</small>
                </div>

                {{-- Masa Kerja --}}
                <div class="form-group">
                    <label for="masa_kerja">Masa Kerja (Tahun)</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-calendar-alt"></i>
                        <input type="number" id="masa_kerja" name="masa_kerja"
                            value="{{ old('masa_kerja', $user->masa_kerja) }}" readonly>
                    </div>
                    <small><i class="fa-solid fa-info-circle"></i> Masa Kerja tidak dapat diubah.</small>
                </div>

                {{-- No. Telepon --}}
                <div class="form-group">
                    <label for="no_telp">No. Telepon</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-phone"></i>
                        <input type="text" id="no_telp" name="no_telp" value="{{ old('no_telp', $user->no_telp) }}"
                            placeholder="Masukkan nomor telepon">
                    </div>
                </div>

                {{-- Alamat --}}
                <div class="form-group full-width">
                    <label for="alamat">Alamat</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-map-marker-alt textarea-icon"></i>
                        <textarea id="alamat" name="alamat" rows="3"
                            placeholder="Masukkan alamat lengkap">{{ old('alamat', $user->alamat) }}</textarea>
                    </div>
                </div>

                {{-- Password Baru --}}
                <div class="form-group">
                    <label for="password">Password Baru</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="password" name="password"
                            placeholder="Isi jika ingin ganti password">
                        <button type="button" class="password-toggle"><i class="fa-solid fa-eye"></i></button>
                    </div>
                    <small id="password-help"><i class="fa-solid fa-info-circle"></i> Password minimal 8
                        karakter.</small>
                    <div class="password-strength-meter">
                        <div class="password-strength-bar"></div>
                    </div>
                </div>

                {{-- Konfirmasi Password --}}
                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Konfirmasi password baru">
                        <button type="button" class="password-toggle"><i class="fa-solid fa-eye"></i></button>
                    </div>
                    <small class="form-text-feedback" id="confirmation-help" style="display: none;"><i
                            class="fa-solid fa-times-circle"></i> Password tidak cocok.</small>
                    <small class="form-text-feedback match" id="confirmation-match" style="display: none;"><i
                            class="fa-solid fa-check-circle"></i> Password cocok.</small>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('atasan.dashboard') }}" class="btn btn-secondary">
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
.card {
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, .05);
    margin-bottom: 25px;
    overflow: hidden;
}

.card-header {
    padding: 1.5rem;
}

.card-title {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
    color: #333;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-body {
    padding: 2rem;
}

.edit-profile-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    margin-bottom: 8px;
    font-weight: 600;
    color: #555;
    font-size: 14px;
}

.input-icon-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon-wrapper>i {
    position: absolute;
    left: 15px;
    color: #aaa;
    z-index: 2;
}

.input-icon-wrapper>i.textarea-icon {
    top: 14px;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px 15px 12px 40px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    transition: border-color 0.2s ease;
}

/* [PERBAIKAN] Mengubah properti 'resize' menjadi 'vertical' */
.form-group textarea {
    resize: vertical;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #800000;
    box-shadow: 0 0 0 2px rgba(128, 0, 0, 0.1);
}

.form-group input[readonly] {
    background-color: #f1f1f1;
    cursor: not-allowed;
    color: #666;
}

.form-group small {
    margin-top: 5px;
    font-size: 0.8rem;
    color: #888;
    display: flex;
    align-items: center;
    gap: 5px;
}

.password-toggle {
    position: absolute;
    right: 1px;
    top: 1px;
    bottom: 1px;
    background: #fff;
    border: none;
    color: #aaa;
    cursor: pointer;
    padding: 0 15px;
    z-index: 2;
    border-radius: 0 6px 6px 0;
}

.password-toggle:hover {
    color: #800000;
}

.form-actions {
    margin-top: 30px;
    text-align: right;
    border-top: 1px solid #eee;
    padding-top: 20px;
    display: flex;
    justify-content: flex-end;
    gap: 15px;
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
    font-size: 14px;
}

.btn-success {
    background-color: #28a745;
    color: #fff;
}

.btn-secondary {
    background-color: #6c757d;
    color: #fff;
}

.password-strength-meter {
    height: 4px;
    background-color: #e9ecef;
    border-radius: 2px;
    margin-top: 8px;
    display: none;
}

.password-strength-bar {
    height: 100%;
    border-radius: 2px;
    transition: width 0.3s ease, background-color 0.3s ease;
}

.password-help.weak,
.form-text-feedback {
    color: #dc3545;
}

.password-help.medium {
    color: #ffc107;
}

.password-help.strong {
    color: #28a745;
}

.password-strength-bar.weak {
    background-color: #dc3545;
}

.password-strength-bar.medium {
    background-color: #ffc107;
}

.password-strength-bar.strong {
    background-color: #28a745;
}

.form-text-feedback.match {
    color: #28a745;
}

@media (max-width: 768px) {
    .edit-profile-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fungsi untuk toggle password visibility
    document.querySelectorAll('.password-toggle').forEach(function(toggle) {
        toggle.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });

    const passwordInput = document.getElementById('password');
    const confirmationInput = document.getElementById('password_confirmation');
    const passwordHelp = document.getElementById('password-help');
    const passwordStrength = document.querySelector('.password-strength-meter');
    const passwordStrengthBar = document.querySelector('.password-strength-bar');
    const confirmationHelp = document.getElementById('confirmation-help');
    const confirmationMatch = document.getElementById('confirmation-match');

    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;

            function checkPasswordStrength(password) {
                let strength = 0;
                if (password.length >= 8) {
                    strength += 25;
                    if (password.match(/[a-z]/)) strength += 25;
                    if (password.match(/[A-Z]/)) strength += 25;
                    if (password.match(/[0-9]/)) strength += 25;
                }

                if (strength < 50) return {
                    strength,
                    level: 'weak',
                    feedback: 'Password lemah.'
                };
                if (strength < 75) return {
                    strength,
                    level: 'medium',
                    feedback: 'Password sedang.'
                };
                if (strength >= 75) return {
                    strength,
                    level: 'strong',
                    feedback: 'Password kuat.'
                };
                return {
                    strength: 0,
                    level: 'weak',
                    feedback: 'Password minimal 8 karakter.'
                };
            }

            const result = checkPasswordStrength(password);
            passwordHelp.innerHTML = `<i class="fa-solid fa-info-circle"></i> ${result.feedback}`;
            passwordHelp.className = `password-help ${result.level}`;

            if (password.length > 0) {
                passwordStrength.style.display = 'block';
                passwordStrengthBar.style.width = result.strength + '%';
                passwordStrengthBar.className = `password-strength-bar ${result.level}`;
            } else {
                passwordStrength.style.display = 'none';
                passwordHelp.innerHTML =
                    '<i class="fa-solid fa-info-circle"></i> Password minimal 8 karakter.';
                passwordHelp.className = '';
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