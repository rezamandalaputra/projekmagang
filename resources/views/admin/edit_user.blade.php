@extends('layouts.admin')

@section('title', 'Edit Data Pegawai')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-user-pen"></i> Edit Data Pegawai</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.user.update', $user->nip) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="form-grid">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-user input-icon"></i>
                        <input type="text" id="nama" name="nama" class="form-control has-icon-left"
                            value="{{ old('nama', $user->nama) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="nip">NIP</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-id-card input-icon"></i>
                        <input type="text" id="nip" name="nip" class="form-control has-icon-left"
                            value="{{ old('nip', $user->nip) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="gol_ruang">Pangkat dan Golongan Kelas</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-layer-group input-icon"></i>
                        <select id="gol_ruang" name="gol_ruang" class="form-control has-icon-left">
                            <option value="">-- Pilih Golongan / Pangkat --</option>
                            @foreach($golRuangOptions as $option)
                            <option value="{{ $option }}" @selected(old('gol_ruang', $user->gol_ruang ?? '') ==
                                $option)>
                                {{ $option }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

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

                <div class="form-group">
                    <label for="masa_kerja">Masa Kerja (tahun)</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-calendar input-icon"></i>
                        <input type="number" id="masa_kerja" name="masa_kerja" class="form-control has-icon-left"
                            value="{{ old('masa_kerja', $user->masa_kerja) }}">
                    </div>
                </div>

                <div class="form-group">
                    <label for="no_telp">No. Telepon</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-phone input-icon"></i>
                        <input type="text" id="no_telp" name="no_telp" class="form-control has-icon-left"
                            value="{{ old('no_telp', $user->no_telp) }}">
                    </div>
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-user-gear input-icon"></i>
                        <select id="role" name="role" class="form-control has-icon-left" required>
                            <option value="pegawai" @selected(old('role', $user->role) == 'pegawai')>Pegawai</option>
                            <option value="petugas_cuti" @selected(old('role', $user->role) == 'petugas_cuti')>Petugas
                            </option>
                            <option value="atasan" @selected(old('role', $user->role) == 'atasan')>Atasan</option>
                            <option value="ketua" @selected(old('role', $user->role) == 'ketua')>Ketua</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="sisa_cuti">Sisa Cuti Tahun Ini (N)</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-hourglass-start input-icon"></i>
                        <input type="number" id="sisa_cuti" name="sisa_cuti" class="form-control has-icon-left"
                            value="{{ old('sisa_cuti', $jatahCuti->sisa_cuti ?? 0) }}">
                    </div>
                </div>

                <div class="form-group">
                    <label for="sisa_cuti_N1">Sisa Cuti Tahun Lalu (N-1)</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-hourglass-half input-icon"></i>
                        <input type="number" id="sisa_cuti_N1" name="sisa_cuti_N1" class="form-control has-icon-left"
                            value="{{ old('sisa_cuti_N1', $jatahCuti->sisa_cuti_N1 ?? 0) }}">
                    </div>
                </div>

                <div class="form-group">
                    <label for="sisa_cuti_N2">Sisa Cuti 2 Tahun Lalu (N-2)</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-hourglass-end input-icon"></i>
                        <input type="number" id="sisa_cuti_N2" name="sisa_cuti_N2" class="form-control has-icon-left"
                            value="{{ old('sisa_cuti_N2', $jatahCuti->sisa_cuti_N2 ?? 0) }}">
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="alamat">Alamat</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-map-marker-alt input-icon"
                            style="align-self: flex-start; padding-top: 12px;"></i>
                        <textarea id="alamat" name="alamat"
                            class="form-control has-icon-left">{{ old('alamat', $user->alamat) }}</textarea>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="password">Password Baru (Opsional)</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input type="password" id="password" name="password"
                            class="form-control has-icon-left has-icon-right">
                        <i class="fa-solid fa-eye toggle-password"></i>
                    </div>
                    <small>Isi hanya jika Anda ingin mengubah password.</small>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.kelola.user') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Update Data</button>
            </div>
        </form>
    </div>
</div>

<style>
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px 20px;
}

.form-group.full-width {
    grid-column: 1 / -1
}

.form-group {
    margin-bottom: 10px
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #333;
    font-size: 0.9rem;
}

.input-wrapper {
    position: relative;
    display: flex;
    align-items: center
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
    font-family: inherit;
    font-size: 0.9rem;
    transition: border-color .3s ease
}

.form-control:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 2px rgba(0, 123, 255, .25)
}

textarea.form-control {
    min-height: 80px;
    padding-top: 10px;
}

.form-control.has-icon-left {
    padding-left: 38px
}

.form-control.has-icon-right {
    padding-right: 38px
}

.input-icon {
    position: absolute;
    left: 12px;
    color: #6c757d;
    font-size: 1rem;
    z-index: 2
}

.toggle-password {
    position: absolute;
    right: 12px;
    color: #6c757d;
    font-size: 1rem;
    cursor: pointer;
    z-index: 2;
    transition: color .3s ease
}

.toggle-password:hover {
    color: #007bff
}

.form-actions {
    margin-top: 25px;
    text-align: right;
    border-top: 1px solid #eee;
    padding-top: 15px
}

.btn {
    padding: 8px 18px;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all .3s ease;
    display: inline-block;
    font-size: 0.9rem;
}

.btn-primary {
    background-color: #28a745;
    color: #fff
}

.btn-primary:hover {
    background-color: #218838;
}

.btn-secondary {
    background-color: #6c757d;
    color: #fff;
    margin-right: 10px
}

.btn-secondary:hover {
    background-color: #5a6268;
}

small {
    font-size: 0.8rem;
    color: #777;
    margin-top: 5px;
    display: block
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