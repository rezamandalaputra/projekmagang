<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Formulir Cuti</title>
    <style>
    body {
        font-family: 'Times New Roman', Times, serif;
        font-size: 12pt;
        margin: 2cm;
    }

    .header {
        text-align: center;
        margin-bottom: 20px;
    }

    .header h3 {
        margin: 0;
        text-decoration: underline;
    }

    .header p {
        margin: 0;
    }

    .content {
        margin-top: 1.5cm;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        padding: 5px;
        vertical-align: top;
    }

    .label {
        width: 30%;
    }

    .colon {
        width: 5%;
    }

    .data-section {
        margin-bottom: 15px;
    }

    .data-section h4 {
        margin: 0 0 10px 0;
        font-size: 12pt;
    }

    .signature-section {
        margin-top: 3cm;
    }

    .signature-box {
        float: right;
        width: 200px;
        text-align: center;
    }

    .signature-name {
        margin-top: 60px;
        text-decoration: underline;
        font-weight: bold;
    }
    </style>
</head>

<body>
    <div class="header">
        <h3>FORMULIR PERMINTAAN DAN PEMBERIAN CUTI</h3>
        <p>Nomor: .....</p>
    </div>

    <div class="content">
        <div class="data-section">
            <h4>I. DATA PEGAWAI</h4>
            <table>
                <tr>
                    <td class="label">Nama</td>
                    <td class="colon">:</td>
                    <td>{{ $cuti->user->nama }}</td>
                </tr>
                <tr>
                    <td class="label">NIP</td>
                    <td class="colon">:</td>
                    <td>{{ $cuti->user->nip }}</td>
                </tr>
                <tr>
                    <td class="label">Jabatan</td>
                    <td class="colon">:</td>
                    <td>{{ $cuti->user->jabatan ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Unit Kerja</td>
                    <td class="colon">:</td>
                    <td>Pengadilan Negeri Sidoarjo Kelas IA Khusus</td>
                </tr>
            </table>
        </div>

        <div class="data-section">
            <h4>II. JENIS CUTI YANG DIAMBIL</h4>
            <p>{{ $cuti->jenis_cuti }}</p>
        </div>

        <div class="data-section">
            <h4>III. ALASAN CUTI</h4>
            <p>{{ $cuti->alasan }}</p>
        </div>

        <div class="data-section">
            <h4>IV. LAMANYA CUTI</h4>
            <table>
                <tr>
                    <td class="label">Selama</td>
                    <td class="colon">:</td>
                    <td>{{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->diffInDays(\Carbon\Carbon::parse($cuti->tanggal_selesai)) + 1 }}
                        Hari</td>
                </tr>
                <tr>
                    <td class="label">Mulai tanggal</td>
                    <td class="colon">:</td>
                    <td>{{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d F Y') }} s/d
                        {{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d F Y') }}</td>
                </tr>
            </table>
        </div>

        <div class="signature-section">
            <div class="signature-box">
                <p>Hormat saya,</p>
                <p class="signature-name">({{ $cuti->user->name }})</p>
                <p>NIP. {{ $cuti->user->nip }}</p>
            </div>
        </div>
    </div>
</body>

</html>