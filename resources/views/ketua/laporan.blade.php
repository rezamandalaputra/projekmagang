@extends('layouts.app')

@section('title', 'Laporan Pengajuan Cuti')

@section('content')
<div class="card" id="laporan-card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-folder-open"></i> Laporan Pengajuan Cuti</h2>
    </div>
    <div class="card-body">

        {{-- Filter Section --}}
        <div class="filter-section">
            <form id="filter-form" action="{{ route('laporan') }}" method="GET">
                <div class="filter-grid">
                    <div class="form-group">
                        <label for="bulan">Pilih Bulan</label>
                        <select id="bulan" name="bulan" class="form-control filter-input" onchange="this.form.submit()">
                            <option value="">Semua Bulan</option>
                            <option value="1" @selected(request('bulan')==1)>Januari</option>
                            <option value="2" @selected(request('bulan')==2)>Februari</option>
                            <option value="3" @selected(request('bulan')==3)>Maret</option>
                            <option value="4" @selected(request('bulan')==4)>April</option>
                            <option value="5" @selected(request('bulan')==5)>Mei</option>
                            <option value="6" @selected(request('bulan')==6)>Juni</option>
                            <option value="7" @selected(request('bulan')==7)>Juli</option>
                            <option value="8" @selected(request('bulan')==8)>Agustus</option>
                            <option value="9" @selected(request('bulan')==9)>September</option>
                            <option value="10" @selected(request('bulan')==10)>Oktober</option>
                            <option value="11" @selected(request('bulan')==11)>November</option>
                            <option value="12" @selected(request('bulan')==12)>Desember</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jenis_cuti">Jenis Cuti</label>
                        <select name="jenis_cuti" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Semua Jenis --</option>
                            <option value="tahunan" {{ request('jenis_cuti') == 'tahunan' ? 'selected' : '' }}>Tahunan
                            </option>
                            <option value="besar" {{ request('jenis_cuti') == 'besar' ? 'selected' : '' }}>Besar
                            </option>
                            <option value="sakit" {{ request('jenis_cuti') == 'sakit' ? 'selected' : '' }}>Sakit
                            </option>
                            <option value="melahirkan" {{ request('jenis_cuti') == 'melahirkan' ? 'selected' : '' }}>
                                Melahirkan</option>
                            <option value="alasan_penting"
                                {{ request('jenis_cuti') == 'alasan_penting' ? 'selected' : '' }}>Alasan Penting
                            </option>
                            <option value="diluar_tanggungan_negara"
                                {{ request('jenis_cuti') == 'diluar_tanggungan_negara' ? 'selected' : '' }}>Diluar
                                Tanggungan Negara</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="status_cuti">Status Cuti</label>
                        <select name="status_cuti" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Semua Status --</option>
                            <option value="pending" {{ request('status_cuti') == 'pending' ? 'selected' : '' }}>Pending
                            </option>
                            <option value="disetujui" {{ request('status_cuti') == 'disetujui' ? 'selected' : '' }}>
                                Disetujui</option>
                            <option value="ditolak" {{ request('status_cuti') == 'ditolak' ? 'selected' : '' }}>Ditolak
                            </option>
                        </select>
                    </div>
                </div>
            </form>
        </div>

        {{-- Action Buttons --}}
        <div class="action-buttons">
            <button id="printButton" class="btn btn-secondary">
                <i class="fa-solid fa-print"></i> Cetak Laporan
            </button>
        </div>

        {{-- Report Table --}}
        <div id="report-table-section">
            <div class="print-header">
                <p>Periode:
                    {{ request('bulan') 
                        ? \Carbon\Carbon::createFromDate(null, (int) request('bulan'), 1)->translatedFormat('F') 
                        : 'Semua Bulan' }}
                    {{ date('Y') }}
                </p>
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
                    @forelse ($laporanCuti as $cuti)
                    <tr>
                        <td>{{ $cuti->user->nama }}</td>
                        <td>{{ $cuti->user->nip }}</td>
                        <td>{{ ucfirst($cuti->jenis_cuti) }}</td>
                        <td>{{ \Carbon\Carbon::parse($cuti->created_at)->format('d M Y') }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($cuti->tanggal_mulai)
                                ->diffInDays(\Carbon\Carbon::parse($cuti->tanggal_selesai)) + 1 }} Hari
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
                            <div class="table-actions">
                                {{-- Detail --}}
                                <a href="{{ route('detaillaporan', $cuti) }}" class="btn btn-info" title="Lihat Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                {{-- Hapus --}}
                                <form action="{{ route('laporanhapus', $cuti->id) }}" method="POST"
                                    onsubmit="return confirm('Anda yakin ingin menghapus data ini secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Hapus">
                                        <i class="fa-solid fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>

                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center;">Tidak ada data yang cocok dengan filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- CSS dan JavaScript Khusus --}}
<style>
.status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 5px 12px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 500;
    line-height: 1;
    min-width: 100px;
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

.filter-section {
    padding-bottom: 20px;
    margin-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    align-items: flex-end;
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

.btn {
    padding: 10px 15px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-secondary {
    background-color: #6c757d;
    color: #fff;
}

.btn-secondary:hover {
    background-color: #5a6268;
}

.action-buttons {
    margin-bottom: 20px;
    text-align: right;
}

/* [PERBAIKAN] Style untuk grup tombol aksi di tabel */
.table-actions {
    display: flex;
    justify-content: center;
    gap: 5px;
    /* Memberi jarak antar tombol */
}

.table-actions .btn {
    padding: 8px 12px;
    /* Menyeragamkan ukuran tombol */
}

.table-actions .btn i {
    margin: 0;
    /* Menghapus margin agar ikon pas di tengah */
}

/* Style untuk tombol Info (Detail) */
/* Paksa tombol Detail (Info) jadi merah */
.btn-info {
    background-color: #b81717ff !important;
    color: #fff !important;
    border: none !important;
}

.btn-info:hover,
.btn-info:focus,
.btn-info:active {
    background-color: #780d12ff !important;
    color: #fff !important;
    border: none !important;
    box-shadow: none !important;
    outline: none !important;
}


/* Style untuk tombol Danger (Hapus) */
.btn-danger {
    background-color: #b81717ff;
    color: #fff;
}

.btn-danger:hover {
    background-color: #780d12ff;
}

@media print {
    @page {
        size: A4;
        margin: 0;
    }

    body {
        margin: 1.6cm;
        background-color: #fff;
    }

    body * {
        visibility: hidden;
    }

    #laporan-card,
    #laporan-card * {
        visibility: visible;
    }

    #laporan-card {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        box-shadow: none !important;
        border: none !important;
        padding: 0 !important;
    }

    #laporan-card .filter-section,
    #laporan-card .action-buttons,
    #laporan-card .card-header {
        display: none !important;
    }

    .print-header {
        display: block;
        text-align: center;
        margin-bottom: 20px;
        border-bottom: 2px solid #000;
        padding-bottom: 10px;
    }

    .print-header h2 {
        margin: 0;
        font-size: 1.5rem;
    }

    .print-header p {
        margin: 5px 0 0;
        font-size: 1rem;
    }

    /* Perbaikan tabel */
    .history-table {
        font-size: 10pt;
        width: 100%;
        border-collapse: collapse;
    }

    .history-table th,
    .history-table td {
        border: 1px solid #000 !important;
        /* garis tebal jelas */
        padding: 6px;
        text-align: center;
    }

    /* Badge tetap ada border */
    .status-badge {
        border: 1px solid #000 !important;
        padding: 2px 6px;
    }

    /* Sembunyikan kolom aksi */
    th:last-child,
    td:last-child {
        display: none !important;
    }
}
</style>

<script>
document.getElementById('printButton').addEventListener('click', function() {
    window.print();
});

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