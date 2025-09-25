@extends('layouts.admin')

@section('title', 'Kelola User Pegawai')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-users-cog"></i> Kelola User Pegawai</h2>
    </div>
    <div class="card-body">

        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="actions-header">
            <p>Anda dapat menambahkan pegawai satu per satu secara manual atau mengimpor data massal dari file Excel.
            </p>
            <a href="{{ route('admin.user.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-user-plus"></i> Tambah User Manual
            </a>
        </div>

        <div class="import-section">
            <h3><i class="fa-solid fa-file-import"></i> Impor Data Pegawai dari Excel</h3>
            <form action="{{ route('admin.user.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="file-upload-wrapper">
                    <input type="file" id="file-upload" name="file_pegawai" accept=".xls,.xlsx" required>

                    <label for="file-upload" class="file-upload-label" id="file-upload-label">
                        <i class="fa-solid fa-cloud-upload-alt"></i>
                        <span id="file-upload-text">Pilih File Excel untuk Diunggah atau Tarik ke Sini</span>
                    </label>
                </div>
                <button type="submit" class="btn btn-secondary btn-import">
                    <i class="fa-solid fa-upload"></i> Unggah dan Impor
                </button>
            </form>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-users"></i> Daftar Pegawai Terdaftar</h2>
    </div>
    <div class="card-body">

        <div class="search-container">
            <form action="{{ route('admin.kelola.user') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control"
                        placeholder="Cari berdasarkan Nama atau NIP..." value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="fa-solid fa-search"></i> Cari
                    </button>
                </div>
            </form>
        </div>

        <div class="total-pegawai">
            Total Pegawai Terdaftar: <strong>{{ $users->total() }}</strong>
        </div>

        <table class="history-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                    <th>NIP</th>
                    <th>Jabatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                <tr>
                    <td>{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                    <td>{{ $user->nama }}</td>
                    <td>{{ $user->nip }}</td>
                    <td>{{ $user->jabatan ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.user.edit', $user->nip) }}" class="btn-detail">Edit</a>
                        <a href="javascript:void(0)" class="btn-detail" onclick="if(confirm('Apakah Anda yakin ingin menghapus pegawai ini?')) { 
                            fetch('{{ route('admin.user.destroy', $user->nip) }}', {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json',
                                },
                            }).then(res => {
                                if(res.ok) window.location.href = '{{ route('admin.kelola.user') }}';
                            });
                        }">
                            Hapus
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center;">
                        @if(request('search'))
                        Pegawai dengan nama atau NIP "{{ request('search') }}" tidak ditemukan.
                        @else
                        Belum ada data pegawai.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination-links">
            {{-- [UBAH] Gunakan appends agar filter tetap terbawa saat pindah halaman --}}
            {{ $users->appends(request()->input())->links() }}
        </div>
    </div>
</div>
{{-- CSS Khusus --}}
<style>
.search-container {
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.input-group {
    display: flex;
    width: 100%;
}

.input-group .form-control {
    flex: 1 1 auto;
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
    padding: 10px;
    border: 1px solid #ccc;
}

.input-group .btn {
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
    display: flex;
    align-items: center;
    gap: 5px;
}

/* Sisa CSS lainnya biarkan sama */
.total-pegawai {
    margin-bottom: 15px;
    font-size: 1rem;
    font-weight: 500;
    color: #333;
}

.pagination-links {
    margin-top: 25px;
    display: flex;
    justify-content: center;
}

.total-pegawai {
    margin-bottom: 15px;
    font-size: 1rem;
    font-weight: 500;
    color: #333;
}

.pagination-links {
    margin-top: 25px;
    display: flex;
    justify-content: center;
}

/* Style untuk panah navigasi agar pasti terlihat */
.pagination {
    display: flex;
    padding-left: 0;
    list-style: none;
    border-radius: 0.25rem;
}

.page-item:first-child .page-link {
    border-top-left-radius: 0.25rem;
    border-bottom-left-radius: 0.25rem;
}

.page-item:last-child .page-link {
    border-top-right-radius: 0.25rem;
    border-bottom-right-radius: 0.25rem;
}

.page-item.active .page-link {
    z-index: 1;
    color: #fff;
    background-color: #d32f2f;
    /* Warna sesuai tema tombol Anda */
    border-color: #d32f2f;
}

.page-item.disabled .page-link {
    color: #6c757d;
    pointer-events: none;
    background-color: #fff;
    border-color: #dee2e6;
}

.page-link {
    position: relative;
    display: block;
    padding: 0.5rem 0.75rem;
    margin-left: -1px;
    line-height: 1.25;
    color: #d32f2f;
    /* Warna sesuai tema tombol Anda */
    background-color: #fff;
    border: 1px solid #dee2e6;
    text-decoration: none;
}

.page-link:hover {
    z-index: 2;
    color: #9b0a0aff;
    text-decoration: none;
    background-color: #e9ecef;
    border-color: #dee2e6;
}

.alert {
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 8px
}

.alert-success {
    color: #155724;
    background-color: #d4edda;
    border-color: #c3e6cb
}

.alert-danger {
    color: #721c24;
    background-color: #f8d7da;
    border-color: #f5c6cb
}

.actions-header {
    margin-bottom: 25px;
    padding-bottom: 25px;
    border-bottom: 1px solid #eee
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
    background-color: #d32f2f;
    color: #fff
}

.btn-primary:hover {
    background-color: #9b0a0aff
}

.btn-secondary {
    background-color: #6c757d;
    color: #fff
}

.btn-secondary:hover {
    background-color: #5a6268
}

.import-section h3 {
    display: flex;
    align-items: center;
    gap: 10px
}

.file-upload-wrapper {
    position: relative;
    margin: 20px 0
}

.file-upload-wrapper input[type=file] {
    display: none
}

.file-upload-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px;
    border: 2px dashed #ddd;
    border-radius: 8px;
    cursor: pointer;
    transition: all .3s ease
}

.file-upload-label:hover {
    border-color: #d32f2f;
    background-color: #f8f9fa
}

.file-upload-label.drag-over {
    border-color: #28a745;
    background-color: #e9f5ec;
}

.file-upload-label i {
    font-size: 32px;
    margin-bottom: 15px;
    color: #9b0a0aff
}

.file-upload-label span {
    font-weight: 600;
    color: #555
}

.btn-detail {
    background-color: #d32f2f;
    color: #fff;
    padding: 5px 12px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px
}

.btn-detail:hover {
    background-color: #9b0a0aff
}
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileUploadInput = document.getElementById('file-upload');
    const fileUploadLabel = document.getElementById('file-upload-label');
    const fileUploadText = document.getElementById('file-upload-text');
    const defaultText = fileUploadText.innerText;

    fileUploadInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            fileUploadText.innerText = 'File dipilih: ' + this.files[0].name;
        } else {
            fileUploadText.innerText = defaultText;
        }
    });

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        document.body.addEventListener(eventName, e => {
            e.preventDefault();
            e.stopPropagation();
        });
    });

    fileUploadLabel.addEventListener('dragover', () => {
        fileUploadLabel.classList.add('drag-over');
    });

    fileUploadLabel.addEventListener('dragleave', () => {
        fileUploadLabel.classList.remove('drag-over');
    });

    fileUploadLabel.addEventListener('drop', e => {
        fileUploadLabel.classList.remove('drag-over');

        const droppedFiles = e.dataTransfer.files;

        if (droppedFiles.length > 0) {
            fileUploadInput.files = droppedFiles;
            fileUploadText.innerText = 'File dipilih: ' + droppedFiles[0].name;
        }
    });
});
</script>
@endpush