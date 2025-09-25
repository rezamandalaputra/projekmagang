@extends('layouts.admin')

@section('title', 'Daftar Hirarki Pegawai')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0"><i class="fa-solid fa-sitemap text-primary"></i> Daftar Hirarki Atasan & Bawahan</h2>
        <a href="{{ route('admin.hirarki.show') }}" class="btn btn-primary"><i class="fa-solid fa-edit"></i> Kelola
            Hirarki</a>
    </div>

    <div class="hirarki-grid">
        @forelse($semua_atasan as $atasan)
        <div class="atasan-card">
            <div class="atasan-header">
                <div class="atasan-icon"><i class="fa-solid fa-user-tie"></i></div>
                <div class="atasan-info">
                    <h5 class="atasan-nama">{{ $atasan->nama }}</h5>
                    <div class="atasan-jabatan">{{ $atasan->jabatan }}</div>
                </div>
                <span class="badge badge-pill badge-info">{{ $atasan->bawahan->count() }} Bawahan</span>
            </div>
            <div class="atasan-body">
                @if($atasan->bawahan->isNotEmpty())
                <ul class="bawahan-list">
                    @foreach($atasan->bawahan as $bawahan)
                    <li>
                        <i class="fa-solid fa-user"></i>
                        <span>{{ $bawahan->nama }} <small>({{ $bawahan->jabatan }})</small></span>
                    </li>
                    @endforeach
                </ul>
                @else
                <div class="no-bawahan">
                    <i class="fa-solid fa-user-slash"></i>
                    <p>Belum ada bawahan yang ditetapkan.</p>
                </div>
                @endif
            </div>
        </div>
        @empty
        <p class="text-center">Tidak ada data atasan ditemukan.</p>
        @endforelse
    </div>

    @if($pegawai_tanpa_atasan->isNotEmpty())
    <div class="card mt-4 border-warning shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h4><i class="fa-solid fa-exclamation-triangle"></i> Pegawai Tanpa Atasan!</h4>
        </div>
        <div class="card-body">
            <p>Pegawai berikut ini belum memiliki atasan. Silakan tetapkan melalui halaman "Kelola Hirarki".</p>
            <ul class="list-group list-group-flush">
                @foreach($pegawai_tanpa_atasan as $pegawai)
                <li class="list-group-item">{{ $pegawai->nama }} ({{ $pegawai->jabatan }})</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif
</div>

<style>
.hirarki-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
    gap: 20px;
}

.atasan-card {
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.atasan-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.atasan-header {
    display: flex;
    align-items: center;
    padding: 15px;
    background-color: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
}

.atasan-icon {
    font-size: 1.5rem;
    color: #d32f2f;
    margin-right: 15px;
    flex-shrink: 0;
}

.atasan-info {
    flex-grow: 1;
}

.atasan-nama {
    font-weight: 600;
    margin-bottom: 0;
}

.atasan-jabatan {
    font-size: 0.85em;
    color: #6c757d;
}

.atasan-body {
    padding: 15px;
}

.bawahan-list {
    list-style: none;
    padding-left: 0;
    margin-bottom: 0;
}

.bawahan-list li {
    padding: 8px 0;
    display: flex;
    align-items: center;
    color: #343a40;
    border-bottom: 1px solid #f1f1f1;
}

.bawahan-list li:last-child {
    border-bottom: none;
}

.bawahan-list i {
    color: #6c757d;
    margin-right: 10px;
}

.bawahan-list small {
    color: #6c757d;
    font-style: italic;
}

.no-bawahan {
    text-align: center;
    padding: 20px;
    color: #6c757d;
}

.no-bawahan i {
    font-size: 2rem;
    margin-bottom: 10px;
    display: block;
}
</style>
@endsection