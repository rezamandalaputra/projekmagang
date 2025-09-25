@extends('layouts.admin')

@section('title', 'Riwayat Cuti Pegawai')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-history"></i> Riwayat Semua Pengajuan Cuti</h2>
    </div>
    <div class="card-body">

        {{-- Filter Section --}}
        <div class="filter-section">
            <form id="filter-form" action="{{ route('admin.riwayat.cuti') }}" method="GET">
                <div class="filter-grid">
                    <div class="form-group">
                        <label for="tahun">Filter Berdasarkan Tahun Pengajuan</label>
                        <select id="tahun" name="tahun" class="form-control filter-input">
                            <option value="">Semua Tahun</option>
                            @php
                            for ($i = 0; $i < 5; $i++) { $tahun=date('Y') - $i; echo '<option value="' . $tahun . '" ' .
                                (request('tahun')==$tahun ? 'selected' : '' ) . '>' . $tahun . '</option>' ; } @endphp
                                </select>
                    </div>
                </div>
            </form>
        </div>

        <table class="history-table">
            <thead>
                <tr>
                    <th>Nama Pegawai</th>
                    <th>NIP</th>
                    <th>Jenis Cuti</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Lama Cuti</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($semuaCuti as $cuti)
                <tr>
                    <td>{{ $cuti->user->nama }}</td>
                    <td>{{ $cuti->user->nip }}</td>
                    <td>{{ ucwords(str_replace('_', ' ', $cuti->jenis_cuti)) }}</td>
                    <td>{{ \Carbon\Carbon::parse($cuti->tanggal_pengajuan)->format('d M Y') }}</td>
                    <td>{{ $cuti->lama_cuti }} Hari</td>
                    <td>
                        {{-- [UBAH] Ganti seluruh blok logika status ini --}}
                        @php
                        $statusClass = 'status-menunggu';
                        $statusText = 'Menunggu';
                        $statusIcon = '<i class="fa-solid fa-clock"></i>';

                        switch ($cuti->status) {
                        case 'disetujui':
                        $statusClass = 'status-disetujui';
                        $statusText = 'Disetujui';
                        $statusIcon = '<i class="fa-solid fa-check-circle"></i>';
                        break;
                        case 'ditolak':
                        $statusClass = 'status-ditolak';
                        $statusText = 'Ditolak';
                        $statusIcon = '<i class="fa-solid fa-times-circle"></i>';
                        break;
                        case 'ditangguhkan':
                        $statusClass = 'status-ditangguhkan';
                        $statusText = 'Ditangguhkan';
                        $statusIcon = '<i class="fa-solid fa-pause-circle"></i>';
                        break;
                        case 'dibatalkan':
                        case 'disesuaikan':
                        $statusClass = 'status-ditolak'; // Warna merah
                        $statusText = 'Dibatalkan';
                        $statusIcon = '<i class="fa-solid fa-ban"></i>';
                        break;
                        }
                        @endphp
                        <span class="status-badge {{ $statusClass }}">
                            {!! $statusIcon !!} {{ $statusText }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.riwayat.cuti.detail', $cuti) }}" class="btn-detail">Lihat Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada riwayat pengajuan cuti.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<style>
.filter-section {
    padding-bottom: 20px;
    margin-bottom: 20px;
    border-bottom: 1px solid #eee
}

.filter-grid {
    max-width: 300px
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    box-sizing: border-box;
    font-family: inherit;
    font-size: 14px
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

/* Style untuk tabel agar konsisten */
.history-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
}

.history-table th,
.history-table td {
    border: 1px solid #dee2e6;
    padding: 8px;
    text-align: center;
    vertical-align: middle;
}

.history-table th {
    background-color: #fee2e2;
    /* Warna header dari halaman lain */
}

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 5px 12px;
    border-radius: 50px;
    /* Membuat bentuknya menjadi seperti pil */
    font-size: 0.85rem;
    font-weight: 500;
    line-height: 1;
}

.status-badge i {
    margin-right: 6px;
    /* Jarak antara ikon dan tulisan */
}

/* Warna untuk setiap status */
.status-disetujui {
    background-color: #d4edda;
    color: #155724;
}

.status-ditolak {
    background-color: #f8d7da;
    color: #721c24;
}

.status-menunggu {
    background-color: #fff3cd;
    color: #856404;
}

.status-ditangguhkan {
    background-color: #ffe8cc;
    color: #995404;
}

.status-dibatalkan {
    background-color: #e9ecef;
    /* Abu-abu */
    color: #495057;
}

.status-disesuaikan {
    background-color: #e0e7ff;
    /* Biru muda */
    color: #3730a3;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filter-form');
    const filterInputs = document.querySelectorAll('.filter-input');

    filterInputs.forEach(input => {
        input.addEventListener('change', function() {
            filterForm.submit();
        });
    });
});
</script>
@endsection