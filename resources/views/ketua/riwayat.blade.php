@extends('layouts.app')

@section('title', 'Riwayat Cuti Pegawai')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-history"></i> Riwayat Semua Pengajuan Cuti</h2>
    </div>
    <div class="card-body">

        {{-- Filter Section --}}
        <div class="filter-section">
            <form id="filter-form" action="{{ route('riwayat') }}" method="GET">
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
                    <td>{{ $cuti->jenis_cuti }}</td>
                    <td>{{ \Carbon\Carbon::parse($cuti->created_at)->format('d M Y') }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->diffInDays(\Carbon\Carbon::parse($cuti->tanggal_selesai)) + 1 }}
                        Hari
                    </td>
                    <td>
                        @php
                        $statusClass = 'status-menunggu';
                        $statusText = 'Menunggu';
                        $statusIcon = '<i class="fa-solid fa-clock"></i>';

                        switch ($cuti->status) {
                        case 'disetujui':
                        $statusClass = 'status-disetujui'; $statusText = 'Disetujui';
                        $statusIcon = '<i class="fa-solid fa-check-circle"></i>'; break;
                        case 'ditolak':
                        $statusClass = 'status-ditolak'; $statusText = 'Ditolak';
                        $statusIcon = '<i class="fa-solid fa-times-circle"></i>'; break;
                        case 'ditangguhkan':
                        $statusClass = 'status-ditangguhkan'; $statusText = 'Ditangguhkan';
                        $statusIcon = '<i class="fa-solid fa-pause-circle"></i>'; break;
                        case 'dibatalkan':
                        case 'disesuaikan':
                        $statusClass = 'status-ditolak'; $statusText = 'Dibatalkan';
                        $statusIcon = '<i class="fa-solid fa-ban"></i>'; break;
                        }
                        @endphp
                        <span class="status-badge {{ $statusClass }}">
                            {!! $statusIcon !!} {{ $statusText }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('detailriwayat', $cuti) }}" class="btn-detail">Lihat Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada riwayat pengajuan cuti yang cocok dengan
                        filter.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<style>
.main-content {
    padding: 15px 10px;
    max-width: 1200px;
    margin: 0 auto;
}

.card-header {
    display: flex;
    background-color: #ffffff;
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    border-bottom: 1px solid #eee;
}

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

.status-badge i {
    margin-right: 6px;
}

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
    color: #495057;
}

.status-disesuaikan {
    background-color: #e0e7ff;
    color: #3730a3;
}

.btn-detail:hover {
    background-color: #9b0a0aff
}

/* Tabel Riwayat */
.history-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.history-table th,
.history-table td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}

/* Header tabel warna merah lebih terang */
/* Header tabel merah muda */
.history-table th {
    background-color: #fee2e2;
    /* red-200 */
    color: black;
    /* teks hitam supaya jelas */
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