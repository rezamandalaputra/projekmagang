@extends('layouts.admin')

@section('title', 'Tambah User Manual')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-user-plus"></i> Formulir Tambah Pegawai Baru</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.user.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <!-- Nama -->
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-user input-icon"></i>
                        <input type="text" id="nama" name="nama" class="form-control has-icon-left"
                            value="{{ old('nama') }}" required>
                    </div>
                </div>

                <!-- NIP -->
                <div class="form-group">
                    <label for="nip">NIP</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-id-card input-icon"></i>
                        <input type="text" id="nip" name="nip" class="form-control has-icon-left"
                            value="{{ old('nip') }}" required>
                    </div>
                </div>

                <!-- Gol/Ruang & Pangkat (Dropdown Gabungan) -->
                <div class="form-group">
                    <label for="gol_ruang">Pangkat dan Golongan Kelas</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-layer-group input-icon"></i>
                        <select id="gol_ruang" name="gol_ruang" class="form-control has-icon-left">
                            <option value="">-- Pilih Golongan / Pangkat --</option>
                            @foreach($golRuangOptions as $option)
                                <option value="{{ $option }}" @selected(old('gol_ruang', $user->gol_ruang ?? '') == $option)>
                                    {{ $option }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Jabatan (Dropdown) -->
                <div class="form-group">
                    <label for="jabatan">Jabatan</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-briefcase input-icon"></i>
                        <select id="jabatan" name="jabatan" class="form-control has-icon-left">
                            <option value="">-- Pilih Jabatan --</option>
                            @foreach($jabatanOptions as $key => $label)
                                <option value="{{ $key }}" @selected(old('jabatan', $user->jabatan ?? '') == $key)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Masa Kerja -->
                <div class="form-group">
                    <label for="masa_kerja">Masa Kerja (tahun)</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-calendar input-icon"></i>
                        <input type="number" id="masa_kerja" name="masa_kerja" class="form-control has-icon-left"
                            value="{{ old('masa_kerja') }}">
                    </div>
                </div>

                <!-- No Telp -->
                <div class="form-group">
                    <label for="no_telp">No. Telepon</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-phone input-icon"></i>
                        <input type="text" id="no_telp" name="no_telp" class="form-control has-icon-left"
                            value="{{ old('no_telp') }}">
                    </div>
                </div>

                <!-- Role -->
                <div class="form-group">
                    <label for="role">Role</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-user-gear input-icon"></i>
                        <select id="role" name="role" class="form-control has-icon-left" required>
                            <option value="pegawai">Pegawai</option>
                            <option value="petugas_cuti">Petugas</option>
                            <option value="atasan">Atasan</option>
                            <option value="ketua">Ketua</option>
                        </select>
                    </div>
                </div>

                <!-- Alamat -->
                <div class="form-group full-width">
                    <label for="alamat">Alamat</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-map-marker-alt input-icon"
                            style="align-self: flex-start; padding-top: 12px;"></i>
                        <textarea id="alamat" name="alamat"
                            class="form-control has-icon-left">{{ old('alamat') }}</textarea>
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group full-width">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input type="password" id="password" name="password"
                            class="form-control has-icon-left has-icon-right" required>
                        <i class="fa-solid fa-eye toggle-password"></i>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.kelola.user') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Pegawai</button>
            </div>
        </form>
    </div>
</div>

<style>
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px
}

.form-group.full-width {
    grid-column: 1 / -1
}

.form-group {
    margin-bottom: 15px
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #333
}

.input-wrapper {
    position: relative;
    display: flex;
    align-items: center
}

.form-control {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    box-sizing: border-box;
    font-family: inherit;
    font-size: 14px;
    transition: border-color .3s ease
}

.form-control:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 2px rgba(0, 123, 255, .25)
}

.form-control.has-icon-left {
    padding-left: 45px
}

.form-control.has-icon-right {
    padding-right: 45px
}

.input-icon {
    position: absolute;
    left: 15px;
    color: #6c757d;
    font-size: 16px;
    z-index: 2
}

.toggle-password {
    position: absolute;
    right: 15px;
    color: #6c757d;
    font-size: 16px;
    cursor: pointer;
    z-index: 2;
    transition: color .3s ease
}

.toggle-password:hover {
    color: #007bff
}

.form-actions {
    margin-top: 30px;
    text-align: right;
    border-top: 1px solid #eee;
    padding-top: 20px
}

.btn {
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all .3s ease;
    display: inline-block
}

.btn-primary {
    background-color: #28a745;
    color: #fff
}

.btn-primary:hover {
    background-color: #218838;
    transform: translateY(-1px)
}

.btn-secondary {
    background-color: #6c757d;
    color: #fff;
    margin-right: 10px
}

.btn-secondary:hover {
    background-color: #5a6268;
    transform: translateY(-1px)
}

@media (max-width:768px) {
    .form-grid {
        grid-template-columns: 1fr
    }

    .form-actions {
        text-align: center
    }

    .btn {
        width: 100%;
        margin-bottom: 10px
    }

    .btn-secondary {
        margin-right: 0
    }
}
</style>

<script>
document.querySelectorAll('.toggle-password').forEach(item => {
    item.addEventListener('click', function() {
        const t = this.previousElementSibling;
        'password' === t.type ? (t.type = 'text', this.classList.remove('fa-eye'), this.classList.add(
            'fa-eye-slash')) : (t.type = 'password', this.classList.remove('fa-eye-slash'), this
            .classList.add('fa-eye'))
    })
});
</script>
@endsection