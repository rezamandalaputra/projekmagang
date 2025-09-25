@extends('layouts.app')

@section('title', 'Verifikasi Cuti ketua')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">
            <i class="fa-solid fa-check"></i> Verifikasi Cuti Pegawai
        </h2>
    </div>

    <form action="{{-- route('your.filter.route') --}}" method="GET">
        <div class="form-filter">
            <div class="form-group">
                <label for="jabatan" class="label">Jabatan</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-building input-icon"></i>
                    <select id="jabatan" name="jabatan" class="form-control ps-4">
                        <option value="">-- Pilih Jabatan --</option>
                        <option value="HAKIM" {{ old('jabatan') == 'HAKIM' ? 'selected' : '' }}>A. HAKIM</option>
                        <option value="SEKRETARIS" {{ old('jabatan') == 'SEKRETARIS' ? 'selected' : '' }}>B. SEKRETARIS
                        </option>
                        <option value="PANITERA PENGGANTI"
                            {{ old('jabatan') == 'PANITERA PENGGANTI' ? 'selected' : '' }}>C. PANITERA PENGGANTI
                        </option>
                        <option value="JURU SITA" {{ old('jabatan') == 'JURU SITA ' ? 'selected' : '' }}>D. JURU SITA
                        </option>
                        <option value="KEPANITERAAN PIDANA"
                            {{ old('jabatan') == 'KEPANITERAAN PIDANA' ? 'selected' : '' }}>E. KEPANITERAAN PIDANA
                        </option>
                        <option value="KEPANITERAAN HUKUM"
                            {{ old('jabatan') == 'KEPANITERAAN HUKUM' ? 'selected' : '' }}>F. KEPANITERAAN HUKUM
                        </option>
                        <option value="KEPANITERAAN PERDATA"
                            {{ old('jabatan') == 'KEPANITERAAN PERDATA' ? 'selected' : '' }}>G. KEPANITERAAN PERDATA
                        </option>
                        <option value="BAGIAN KEPEGAWAIAN / ORTALA"
                            {{ old('jabatan') == 'BAGIAN KEPEGAWAIAN / ORTALA' ? 'selected' : '' }}>H. BAGIAN
                            KEPEGAWAIAN / ORTALA</option>
                        <option value="BAGIAN TATA USAHA & KEUANGAN"
                            {{ old('jabatan') == 'BAGIAN TATA USAHA & KEUANGAN' ? 'selected' : '' }}>I. BAGIAN TATA
                            USAHA & KEUANGAN</option>
                        <option value="BAGIAN PTIP" {{ old('jabatan') == 'BAGIAN PTIP' ? 'selected' : '' }}>J. BAGIAN
                            PTIP</option>
                        <option value="CAKIM" {{ old('jabatan') == 'CAKIM' ? 'selected' : '' }}>K. CAKIM</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                <button type="submit" class="btn btn-filter">Filter</button>
            </div>

        </div>
    </form>

    <div class="card-body">
        <p>Halaman ini digunakan oleh Ketua untuk melakukan verifikasi atas pengajuan cuti pegawai.</p>

        <div class="table-wrapper">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pegawai</th>
                        <th>Jenis Cuti</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengajuanMenunggu as $index => $cuti)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $cuti->user->nama }}</td>
                        <td>{{ $cuti->jenis_cuti }}</td>
                        <td>{{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d M Y') }}</td>
                        <td>
                            @if($cuti->status == 'Disetujui')
                            <span class="badge badge-success">Disetujui</span>
                            @elseif($cuti->status == 'Ditolak')
                            <span class="badge badge-danger">Ditolak</span>
                            @else
                            <span class="badge badge-warning">Menunggu</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('detailketua', $cuti->id) }}" class="btn btn-primary btn-xs btn-detail">
                                <i class="fa-solid fa-eye"></i>
                            </a>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
/* Card */
.main-content {
    padding: 15px 10px;
    max-width: 1200px;
    margin: 0 auto;
}

.card {
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    margin-bottom: 15px;
}

.card-header {
    background-color: #ffffff;
    padding: 12px 16px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-title {
    font-size: 15px;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 6px;
}

.card-title i {
    color: #d32f2f;
}

.card-body {
    padding: 16px;
}

/* Filter form */
.form-filter {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 16px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.label {
    font-weight: bold;
    margin-bottom: 4px;
}

.input-wrapper {
    position: relative;
}

.input-wrapper .input-icon {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #666;
}

.input-wrapper select {
    padding: 8px 8px 8px 35px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

/* Table */
.table-wrapper {
    overflow-x: auto;
}

.history-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.history-table th {
    background-color: #fee2e2;
    color: #111;
    text-align: center;
    border: 1px solid #ddd;
    padding: 10px;
}

.history-table td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}

/* Badge */
.badge {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
}

.badge-success {
    background: #d1fae5;
    color: #065f46;
}

.badge-danger {
    background: #fecaca;
    color: #991b1b;
}

.badge-warning {
    background: #fef3c7;
    color: #92400e;
}

/* Button */
.btn {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 13px;
    text-decoration: none;
    color: #fff;
}

/* Styling tombol filter */
.btn-filter {
    margin-top: 1.7rem;
    /* kebawah sedikit */
    background-color: #dc2626;
    /* warna biru bootstrap */
    color: #fff;
    border-radius: 5px;
    margin-left: -15px;
    padding: 8px 16px;
    font-weight: 500;
    transition: 0.3s ease-in-out;
}

.btn-filter:hover {
    background-color: #ce2323;
    /* hover lebih gelap */
    color: #fff;
}

/* DETAIL (eye) */
.btn-detail {
    background-color: #6c757d !important;
    border-color: #6c757d !important;
}

.btn-detail:hover {
    background-color: #5a6268 !important;
}

.btn-detail:active,
.btn-detail:focus {
    background-color: #2f2f2f !important;
    /* abu tua */
    border-color: #2f2f2f !important;
}

/* PDF (download) */
.btn-pdf {
    background-color: #fd7e14 !important;
    border-color: #fd7e14 !important;
}

.btn-pdf:hover {
    background-color: #e65c00 !important;
}

.btn-pdf:active,
.btn-pdf:focus {
    background-color: #cc5200 !important;
    /* oranye tua */
    border-color: #cc5200 !important;
}


.btn-sm {
    padding: 4px 10px;
    font-size: 12px;
}

.btn-xs {
    padding: 2px 6px;
    font-size: 11px;
}

.btn-primary {
    background: #6c757d;
}

.btn-success {
    background: #fd7e14;
}

.btn-danger {
    background: #dc2626;
}

.btn-primary:hover {
    background: #5a6268;
}

.btn-success:hover {
    background: #e56b0a;
}

.btn-danger:hover {
    background: #991b1b;
}
</style>
@endsection