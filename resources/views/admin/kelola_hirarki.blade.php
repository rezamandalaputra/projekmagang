@extends('layouts.admin')

@section('title', 'Kelola Hirarki Pegawai')

@section('content')
<div class="container py-4">

    <div class="hirarki-instructions">
        <div class="instruction-header">
            <i class="fa-solid fa-circle-info"></i>
            <h3>Cara Mengelola Hirarki</h3>
        </div>
        <ol>
            <li>
                <strong>Pilih Atasan:</strong> Mulai dengan memilih nama atasan dari dropdown pertama. Daftar bawahan di
                sebelah kanan akan otomatis terisi.
            </li>
            <li>
                <strong>Tentukan Bawahan:</strong> Di daftar bawahan, centang satu atau beberapa pegawai yang akan
                menjadi
                bawahan dari atasan yang Anda pilih.
            </li>
            <li>
                <strong>Simpan Perubahan:</strong> Setelah selesai, klik tombol "Simpan" untuk menerapkan hirarki baru.
            </li>
        </ol>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h4 class="mb-0"><i class="fa-solid fa-edit"></i> Penetapan Hirarki</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.hirarki.update') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label for="atasan_nip" class="form-label">
                                <h5><i class="fa-solid fa-user-tie"></i> Pilih Atasan</h5>
                            </label>
                            <select class="form-control form-control-lg" id="atasan_nip" name="atasan_nip" required>
                                <option value="">-- Pilih Atasan --</option>
                                @foreach($semua_atasan as $atasan)
                                <option value="{{ $atasan->nip }}">{{ $atasan->nama }} ({{ $atasan->jabatan }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="form-group">
                            <label for="bawahan" class="form-label">
                                <h5><i class="fa-solid fa-users"></i> Pilih Bawahan</h5>
                            </label>
                            <select multiple class="form-control" id="bawahan" name="bawahan[]" size="8"
                                style="display: none;"></select>
                            <div id="bawahan-checkbox-container" class="checkbox-list-container">
                                <div class="placeholder-text">Pilih atasan terlebih dahulu...</div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="my-4">
                <div class="d-flex justify-content-end">
                    <button type="reset" class="btn btn-outline-secondary mr-2">Reset</button>
                    <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-save"></i>
                        Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mt-4 shadow-sm">
        <div class="card-header bg-light">
            <h4 class="mb-0"><i class="fa-solid fa-sitemap"></i> Hirarki Saat Ini</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table hirarki-table">
                    <thead>
                        <tr>
                            <th>Nama Bawahan</th>
                            <th>Jabatan Bawahan</th>
                            <th>Atasan Saat Ini</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($hirarki_saat_ini as $pegawai)
                        <tr>
                            <td>{{ $pegawai->nama }}</td>
                            <td>{{ $pegawai->jabatan }}</td>
                            <td>
                                @if($pegawai->atasan)
                                <span class="badge badge-success">{{ $pegawai->atasan->nama }}</span>
                                @else
                                <span class="badge badge-secondary">Tidak ada</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-4">Belum ada hirarki yang ditetapkan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.hirarki-instructions {
    background-color: #f3e3e3ff;
    border-left: 5px solid #d32f2f;
    padding: 20px;
    margin-bottom: 30px;
    border-radius: 8px;
}

.instruction-header {
    display: flex;
    align-items: center;
    color: #d32f2f;
    margin-bottom: 10px;
}

.instruction-header i {
    font-size: 1.5rem;
    margin-right: 15px;
}

.hirarki-instructions ol {
    padding-left: 20px;
    margin-bottom: 0;
}

.hirarki-instructions li {
    margin-bottom: 5px;
}

.form-label {
    font-weight: 600;
}

.checkbox-list-container {
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    padding: 10px;
    height: 210px;
    overflow-y: auto;
    background-color: #fff;
}

.checkbox-item {
    display: block;
    position: relative;
    padding: 5px 5px 5px 35px;
    margin-bottom: 5px;
    cursor: pointer;
    font-size: 0.9rem;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
    border-radius: 4px;
    transition: background-color 0.2s ease;
}

.checkbox-item:hover {
    background-color: #e9ecef;
}

.checkbox-item input {
    display: none;
}

.checkbox-item .checkmark {
    position: absolute;
    top: 50%;
    left: 8px;
    transform: translateY(-50%);
    height: 20px;
    width: 20px;
    background-color: #fff;
    border: 1px solid #ccc;
    border-radius: 3px;
}

.checkbox-item input:checked~.checkmark {
    background-color: #d32f2f;
    border-color: #a91616ff;
}

.checkbox-item .checkmark:after {
    content: "";
    position: absolute;
    display: none;
    left: 6px;
    top: 2px;
    width: 5px;
    height: 10px;
    border: solid white;
    border-width: 0 3px 3px 0;
    transform: rotate(45deg);
}

.checkbox-item input:checked~.checkmark:after {
    display: block;
}

.placeholder-text {
    color: #6c757d;
    padding: 10px;
}

/* [BARU] Desain Tabel Hirarki Saat Ini */
.hirarki-table {
    border-collapse: collapse;
    /* Menghilangkan celah antar border */
    width: 100%;
}

.hirarki-table thead th {
    background-color: #f8f9fa;
    color: #495057;
    font-weight: 600;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    text-align: left;
    padding: 1rem;
    /* Menambah ruang/jarak */
    border-bottom: 2px solid #dee2e6;
}

.hirarki-table tbody td {
    padding: 1rem;
    /* Menambah ruang/jarak */
    vertical-align: middle;
    border-bottom: 1px solid #f1f1f1;
}

.hirarki-table tbody tr:last-child td {
    border-bottom: none;
    /* Menghapus border di baris terakhir */
}

.hirarki-table tbody tr {
    transition: background-color 0.2s ease;
}

.hirarki-table tbody tr:hover {
    background-color: #f8f9fa;
}

.badge {
    font-size: 0.85em;
    padding: 0.5em 0.8em;
    font-weight: 600;
}
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const atasanSelect = document.getElementById('atasan_nip');
    const bawahanSelectHidden = document.getElementById('bawahan');
    const bawahanCheckboxContainer = document.getElementById('bawahan-checkbox-container');
    const semuaPegawai = @json($semua_pegawai);
    const hirarkiSaatIni = @json($hirarki_map);

    function updateBawahanList() {
        const selectedAtasanNip = atasanSelect.value;
        bawahanCheckboxContainer.innerHTML = '';
        if (selectedAtasanNip) {
            semuaPegawai.forEach(pegawai => {
                if (pegawai.nip === selectedAtasanNip) return;
                const isChecked = hirarkiSaatIni[pegawai.nip] === selectedAtasanNip;
                const label = document.createElement('label');
                label.className = 'checkbox-item';
                label.innerHTML =
                    `<input type="checkbox" value="${pegawai.nip}" ${isChecked ? 'checked' : ''}><span class="checkmark"></span><span>${pegawai.nama} (${pegawai.jabatan})</span>`;
                label.querySelector('input[type="checkbox"]').addEventListener('change', function() {
                    updateHiddenSelect();
                });
                bawahanCheckboxContainer.appendChild(label);
            });
        } else {
            bawahanCheckboxContainer.innerHTML =
                '<div class="placeholder-text">Pilih atasan terlebih dahulu...</div>';
        }
        updateHiddenSelect();
    }

    function updateHiddenSelect() {
        bawahanSelectHidden.innerHTML = '';
        const checkboxes = bawahanCheckboxContainer.querySelectorAll('input[type="checkbox"]');
        checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
                const option = document.createElement('option');
                option.value = checkbox.value;
                option.selected = true;
                bawahanSelectHidden.appendChild(option);
            }
        });
    }

    atasanSelect.addEventListener('change', updateBawahanList);

    document.querySelector('button[type="reset"]').addEventListener('click', function() {
        setTimeout(() => {
            bawahanCheckboxContainer.innerHTML =
                '<div class="placeholder-text">Pilih atasan terlebih dahulu...</div>';
            updateHiddenSelect();
        }, 0);
    });
});
</script>
@endpush