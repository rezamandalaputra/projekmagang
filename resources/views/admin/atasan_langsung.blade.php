@extends('layouts.admin')

@section('title', 'Atur Akses Atasan Langsung')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-users-cog"></i> Atur Akses Atasan Langsung</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.atasan_langsung.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nip">Pilih NIP Atasan</label>
                <input type="text" id="nip" name="user_nip" class="form-control" autocomplete="off" placeholder="Ketik NIP...">
                <ul id="nip-suggestions" class="suggestions"></ul>
            </div>

            <div class="form-group mt-3">
                <label for="jabatan">Pilih Jabatan yang Bisa Diakses</label>
                <select name="jabatan" id="jabatan" class="form-control" required>
                    <option value="">-- Pilih Jabatan --</option>
                    @foreach(\App\Models\User::jabatanOptions() as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn-detail mt-3">Simpan Akses</button>
        </form>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-list"></i> Daftar Akses Atasan Langsung</h2>
    </div>
    <div class="card-body">
        <table class="history-table">
            <thead>
                <tr>
                    <th>Nama Atasan</th>
                    <th>NIP</th>
                    <th>Jabatan Asli</th>
                    <th>Jabatan yang Bisa Diakses</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($akses as $item)
                <tr>
                    <td>{{ $item->user->nama }}</td>
                    <td>{{ $item->user->nip }}</td>
                    <td>{{ $item->user->jabatan }}</td>
                    <td>{{ $item->jabatan }}</td>
                    <td>
                        <form action="{{ route('admin.atasan_langsung.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus akses ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-detail">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada data akses.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const nipInput = document.getElementById('nip');
    const suggestionsBox = document.getElementById('nip-suggestions');

    nipInput.addEventListener('input', function () {
        let query = this.value;

        if (query.length < 2) {
            suggestionsBox.innerHTML = '';
            return;
        }

        fetch(`/admin/search-user?term=${query}`)
            .then(response => response.json())
            .then(data => {
                suggestionsBox.innerHTML = '';
                data.forEach(user => {
                    let li = document.createElement('li');
                    li.textContent = `${user.nip} - ${user.nama} (${user.jabatan})`;
                    li.addEventListener('click', function () {
                        nipInput.value = user.nip;
                        suggestionsBox.innerHTML = '';
                    });
                    suggestionsBox.appendChild(li);
                });
            });
    });
});
</script>

<style>
.suggestions {
    border: 1px solid #ddd;
    max-height: 200px;
    overflow-y: auto;
    margin: 0;
    padding: 0;
    list-style: none;
    position: absolute;
    width: 48.5%;
    background: white;
    z-index: 1000;
}
.suggestions li {
    padding: 8px;
    cursor: pointer;
}
.suggestions li:hover {
    background: #f0f0f0;
}

.form-group label {
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 5px;
    display: block;
}

.form-control {
    font-size: 0.9rem;
    padding: 6px 10px;
    width: 50%;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.history-table {
    font-size: 0.875rem;
    width: 100%;
    border-collapse: collapse;
}

.history-table th,
.history-table td {
    padding: 8px 12px;
    border: 1px solid #ddd;
}

.btn-detail {
    background-color: #ce2626ff;
    color: white;
    padding: 4px 10px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 0.8rem;
    border: none;
    cursor: pointer;
}

.btn-detail:hover {
    background-color: #a81f1fff;
}
</style>
@endsection
