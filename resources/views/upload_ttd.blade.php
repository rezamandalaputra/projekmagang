@extends($layout ?? 'layouts.app')

@section('title', 'Upload Tanda Tangan')

@section('content')
@php
$role = Auth::user()->role ?? null;
$formAction = match($role) {
'admin' => route('admin.ttd.store'),
'ketua' => route('ketua.ttd.store'),
'atasan' => route('atasan.ttd.store'),
'petugas_cuti' => route('petugas_cuti.ttd.store'),
default => '#',
};


$layout = match(Auth::user()->role) {
'pegawai' => 'layouts.pegawai',
'atasan' => 'layouts.atasan',
'petugas_cuti' => 'layouts.petugas',
default => 'layouts.app', // fallback umum
};
@endphp

@extends($layout)
<div class="card upload-ttd-card">
    <div class="card-header">
        <h2 class="card-title">
            <i class="fa-solid fa-signature"></i> Unggah Tanda Tangan Digital
        </h2>
    </div>

    <div class="card-body">
        <p class="card-description">
            Unggah gambar tanda tangan Anda di sini. Gambar ini akan digunakan pada dokumen-dokumen resmi yang
            memerlukan tanda tangan digital. Pastikan gambar berformat <strong>.PNG</strong> dengan latar belakang
            transparan.
        </p>

        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="mt-4">
            @csrf
            <div class="form-group">
                <label for="ttd_image">Pilih File Gambar TTD</label>
                <div class="file-upload-wrapper">
                    <input type="file" id="ttd_image" name="ttd_image" accept="image/png"
                        onchange="previewImage(event)">
                    <label for="ttd_image" class="file-upload-label">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <span id="file-name">Klik untuk memilih file...</span>
                    </label>
                </div>
                <small class="form-text">Format yang diizinkan: PNG. Ukuran maksimal: 1MB.</small>
            </div>

            <div class="preview-container mt-3">
                <p><strong>Pratinjau Gambar:</strong></p>
                @if(!empty($existingTtd))
                <img id="image-preview" src="{{ $existingTtd }}" alt="Pratinjau Tanda Tangan">
                @else
                <img id="image-preview" src="#" alt="Pratinjau akan muncul di sini" style="display: none;">
                @endif
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-upload"></i> Unggah Tanda Tangan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- =============================================================== --}}
{{-- ================ [PERBAIKAN] CSS DITAMBAHKAN ==================== --}}
{{-- =============================================================== --}}
<style>
.card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
    overflow: hidden;
}

.card-header {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid #eee;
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

.card-title i {
    color: #d32f2f;
}

.card-body {
    padding: 1.5rem;
}

.alert {
    padding: 1rem;
    margin-bottom: 1.5rem;
    border-radius: 6px;
}

.alert-success {
    color: #155724;
    background-color: #d4edda;
    border-color: #c3e6cb;
}

.alert-danger {
    color: #721c24;
    background-color: #f8d7da;
    border-color: #f5c6cb;
}

.alert ul {
    margin-bottom: 0;
    padding-left: 20px;
}

.upload-ttd-card {
    max-width: 700px;
    margin: 20px auto;
}

.card-description {
    font-size: 0.95rem;
    color: #666;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.file-upload-wrapper {
    position: relative;
    margin-top: 0.5rem;
}

.file-upload-wrapper input[type="file"] {
    display: none;
}

.file-upload-label {
    display: flex;
    align-items: center;
    padding: 1rem 1.5rem;
    border: 2px dashed #ddd;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.file-upload-label:hover {
    border-color: #d32f2f;
    background-color: #fef8f8;
}

.file-upload-label i {
    font-size: 1.5rem;
    color: #d32f2f;
    margin-right: 1rem;
}

.file-upload-label span {
    font-weight: 500;
}

.preview-container img {
    max-width: 250px;
    max-height: 100px;
    border: 1px solid #eee;
    padding: 5px;
    border-radius: 4px;
    margin-top: 0.5rem;
    background: #f9f9f9;
}

.form-actions {
    margin-top: 1.5rem;
    border-top: 1px solid #eee;
    padding-top: 1.5rem;
    text-align: right;
}

.btn-primary {
    background-color: #d32f2f;
    color: #fff;
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    border: none;
}
</style>

<script>
function previewImage(event) {
    const reader = new FileReader();
    const imagePreview = document.getElementById('image-preview');
    const fileNameSpan = document.getElementById('file-name');

    reader.onload = function() {
        imagePreview.src = reader.result;
        imagePreview.style.display = 'block';
    }

    if (event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
        fileNameSpan.textContent = event.target.files[0].name;
    } else {
        imagePreview.src = '#';
        imagePreview.style.display = 'none';
        fileNameSpan.textContent = 'Klik untuk memilih file...';
    }
}
</script>
@endsection