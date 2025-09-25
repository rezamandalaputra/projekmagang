@extends('layouts.app')

@section('title', 'Detail Pengajuan Cuti')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-file-alt"></i> Detail Pengajuan Cuti</h2>
    </div>
    <div class="card-body">

        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="detail-grid">
            <div class="detail-section">
                <h3><i class="fa-solid fa-user"></i> Data Pegawai</h3>
                <dl class="description-list">
                    <dt>Nama Pegawai</dt>
                    <dd>{{ $cuti->user->name }}</dd>

                    <dt>NIP</dt>
                    <dd>{{ $cuti->user->nip }}</dd>

                    <dt>Jabatan</dt>
                    <dd>{{ $cuti->user->jabatan ?? '-' }}</dd>

                    <dt>Gol/Ruang</dt>
                    <dd>{{ $cuti->user->gol_ruang ?? '-' }}</dd>
                </dl>
            </div>

            <div class="detail-section">
                <h3><i class="fa-solid fa-calendar-alt"></i> Rincian Cuti</h3>
                <dl class="description-list">
                    <dt>Jenis Cuti</dt>
                    <dd>{{ $cuti->jenis_cuti }}</dd>

                    <dt>Tanggal Pengajuan</dt>
                    <dd>{{ \Carbon\Carbon::parse($cuti->created_at)->format('d F Y') }}</dd>

                    <dt>Periode Cuti</dt>
                    <dd>
                        {{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d M Y') }} -
                        {{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d M Y') }}
                    </dd>

                    <dt>Lama Cuti</dt>
                    <dd>{{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->diffInDays(\Carbon\Carbon::parse($cuti->tanggal_selesai)) + 1 }}
                        Hari</dd>
                </dl>
            </div>

            <div class="detail-section full-width">
                <h3><i class="fa-solid fa-info-circle"></i> Keterangan Tambahan</h3>
                <dl class="description-list">
                    <dt>Alasan Cuti</dt>
                    <dd>{{ $cuti->alasan }}</dd>

                    <dt>Alamat Selama Cuti</dt>
                    <dd>{{ $cuti->alamat }}</dd>
                </dl>
            </div>
        </div>

        <div class="status-section">
            Status Pengajuan:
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

            <div class="form-actions">
                <a href="{{ url()->previous() }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i>
                    Kembali</a>

                @if ($cuti->status == 'Menunggu')
                <form action="{{ route('admin.cuti.reject', $cuti->id) }}" method="POST" style="display: inline;"
                    onsubmit="return confirm('Anda yakin ingin menolak pengajuan cuti ini?');">
                    @csrf
                    @method('PATCH')
                </form>
                <form action="{{ route('admin.cuti.approve', $cuti->id) }}" method="POST" style="display: inline;"
                    onsubmit="return confirm('Anda yakin ingin menyetujui pengajuan cuti ini?');">
                    @csrf
                    @method('PATCH')
                    @endif
            </div>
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

    .alert {
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-radius: 6px;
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

    .alert-success {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }

    .detail-section {
        padding-bottom: 1rem;
    }

    .detail-section.full-width {
        grid-column: 1 / -1;
    }

    .detail-section h3 {
        font-size: 1.1rem;
        color: #333;
        margin-top: 0;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .description-list {
        display: grid;
        grid-template-columns: 150px auto;
        gap: 0.5rem;
    }

    .description-list dt {
        font-weight: 600;
        color: #555;
    }

    .description-list dd {
        margin: 0;
    }

    .status-section {
        text-align: center;
        margin-top: 2rem;
        font-size: 1.1rem;
        font-weight: 600;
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


    .form-actions {
        margin-top: 1.5rem;
        text-align: right;
        border-top: 1px solid #eee;
        padding-top: 1.5rem;
    }

    .btn {
        padding: 8px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all .3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-secondary {
        background-color: #6c757d;
        color: #fff;
    }

    .btn-danger {
        background-color: #dc3545;
        color: #fff;
    }

    .btn-success {
        background-color: #28a745;
        color: #fff;
    }

    #tombolSuspend {
        background: #e89b00;
        /* orange muda → orange tua */
        border: none;
        color: #fff !important;
        font-weight: 600;
        transition: 0.3s ease-in-out;
    }

    #tombolSuspend:hover {
        background: #d49922;
        /* hover lebih gelap */
        transform: scale(1.05);
        /* efek membesar saat hover */
    }

    @media (max-width: 768px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }
    }
    </style>
    @endsection