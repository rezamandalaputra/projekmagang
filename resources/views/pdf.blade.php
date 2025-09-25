<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Formulir Permintaan dan Pemberian Cuti</title>
    <style>
    body {
        font-family: 'Times New Roman', Times, serif;
        font-size: 10.5px;
        /* Mengurangi ukuran font dasar */
        margin: 10mm 15mm 10mm 15mm;
        /* Margin halaman lebih kecil (top, right, bottom, left) */
    }

    table {
        border-collapse: collapse;
        width: 100%;
        font-size: 10.5px;
        /* Ukuran font tabel */
        margin-bottom: 5px;
        /* Jarak antar tabel */
    }

    td,
    th {
        border: 1px solid #000;
        padding: 2px 3px;
        /* Mengurangi padding sel */
        vertical-align: top;
        line-height: 1.2;
        /* Mengurangi tinggi baris */
    }

    .no-border,
    .no-border tr,
    .no-border td {
        border: none;
    }

    .center {
        text-align: center;
    }

    .bold {
        font-weight: bold;
    }

    p {
        font-size: 10.5px;
        /* Ukuran font paragraf */
        margin-top: 1px;
        margin-bottom: 1px;
        line-height: 1.2;
    }

    /* Class ini sudah tidak diperlukan untuk blok alamat, tapi bisa dipakai untuk tanggal */
    .text-right {
        text-align: right;
    }

    .title {
        font-size: 12px;
        /* Ukuran font untuk judul */
        margin-bottom: 5px;
    }

    .signature-space {
        height: 40px;
        /* Mengurangi tinggi ruang tanda tangan */
    }

    .checkmark {
        width: 10px;
        height: 10px;
        object-fit: contain;
    }
    </style>
</head>

<body>

    <p><b>LAMPIRAN II :</b> SURAT EDARAN SEKRETARIS MAHKAMAH AGUNG RI NOMOR 13 TAHUN 2019</p>

    <div class="text-left">
        <p>Sidoarjo, {{ \Carbon\Carbon::parse($cuti->created_at)->isoFormat('D MMMM YYYY') }}</p>
    </div>

    <div>
        <p>Yth. Bapak Ketua Pengadilan Negeri Sidoarjo Kelas 1A Khusus</p>
        <p>Di -</p>
        <p style="padding-left: 20px;">Sidoarjo</p>
    </div>


    <p class="center bold title" style="margin-top: 15px;">FORMULIR PERMINTAAN DAN PEMBERIAN CUTI</p>
    <p class="center">Nomor : {{ $nomor_surat }}</p>
    <br>

    <table>
        <tr>
            <td colspan="4" class="bold">I. DATA PEGAWAI</td>
        </tr>
        <tr>
            <td style="width: 15%;">Nama</td>
            <td style="width: 35%;">{{ $pegawai['nama'] }}</td>
            <td style="width: 15%;">NIP</td>
            <td style="width: 35%;">{{ $pegawai['nip'] }}</td>
        </tr>
        <tr>
            <td>Jabatan</td>
            <td>{{ $pegawai['jabatan'] }}</td>
            <td>Gol. Ruang</td>
            <td>{{ $pegawai['gol_ruang'] }}</td>
        </tr>
        <tr>
            <td>Unit Kerja</td>
            <td>{{ $pegawai['unit_kerja'] }}</td>
            <td>Masa Kerja</td>
            <td>{{ $pegawai['masa_kerja'] }} Tahun</td>
        </tr>
    </table>

    <table>
        <tr>
            <td colspan="4" class="bold">II. JENIS CUTI YANG DIAMBIL **</td>
        </tr>
        <tr>
            <td>1. Cuti Tahunan</td>
            <td class="center">
                @if($jenis_cuti === 'tahunan')
                <img src="{{ public_path('img/mark.png') }}" class="checkmark">
                Tahun {{ date('Y') }}
                @endif
            </td>
            <td>2. Cuti Besar</td>
            <td class="center">
                @if($jenis_cuti === 'besar')
                <img src="{{ public_path('img/mark.png') }}" class="checkmark">
                Tahun {{ date('Y') }}
                @endif
            </td>
        </tr>
        <tr>
            <td>3. Cuti Sakit</td>
            <td class="center">
                @if($jenis_cuti === 'sakit')
                <img src="{{ public_path('img/mark.png') }}" class="checkmark">
                Tahun {{ date('Y') }}
                @endif
            </td>
            <td>4. Cuti Melahirkan</td>
            <td class="center">
                @if($jenis_cuti === 'melahirkan')
                <img src="{{ public_path('img/mark.png') }}" class="checkmark">
                Tahun {{ date('Y') }}
                @endif
            </td>
        </tr>
        <tr>
            <td>5. Cuti Karena Alasan Penting</td>
            <td class="center">
                @if($jenis_cuti === 'Cuti Karena Alasan Penting')
                <img src="{{ public_path('img/mark.png') }}" class="checkmark">
                Tahun {{ date('Y') }}
                @endif
            </td>
            <td>6. Cuti di Luar Tanggungan Negara</td>
            <td class="center">
                @if($jenis_cuti === 'Cuti Di Luar Tanggungan Negara')
                <img src="{{ public_path('img/mark.png') }}" class="checkmark">
                Tahun {{ date('Y') }}
                @endif
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <td class="bold">III. ALASAN CUTI</td>
        </tr>
        <tr>
            <td style="min-height: 25px;">{{ $alasan_cuti }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <td colspan="4" class="bold">IV. LAMANYA CUTI</td>
        </tr>
        <tr>
            <td style="width: 9%;">Selama</td>
            <td style="width: 35%;">{{ $lama_cuti }} Hari</td>
            <td style="width: 20%;">Mulai tanggal</td>
            <td style="width: 30%;">{{ $tanggal_mulai }} s/d {{ $tanggal_selesai }}</td>
        </tr>
    </table>

    <table border="1" cellspacing="0" cellpadding="5"
        style="border-collapse: collapse; width: 100%; font-family: 'Times New Roman', serif; font-size: 10.5px;">
        <tr>
            <td colspan="6" style="font-weight: bold;">V. CATATAN CUTI ***</td>
        </tr>
        <tr>
            <td colspan="3" style="width:40%; ">1. CUTI TAHUNAN</td>
            <td style=" text-align: center; width:30%;">PARAF PETUGAS CUTI</td>
            <td style="width:30%;">2. CUTI BESAR</td>
            <td style="width:20%; text-align: center;">
                @if($jenis_cuti === 'besar')
                {{ $lama_cuti }} Hari
                @endif
            </td>
        </tr>
        <tr>
            <td style="text-align: center; width:10%;">TAHUN</td>
            <td style="text-align: center; width:10%;">SISA</td>
            <td style="text-align: center; width:20%;">KETERANGAN</td>
            <td rowspan="4"></td>
            <td style="width:30%;">3. CUTI SAKIT</td>
            <td style="width:20%; text-align: center;">
                @if($jenis_cuti === 'sakit')
                {{ $lama_cuti }} Hari
                @endif
            </td>
        </tr>
        <tr>
            <td style="text-align: center;">N-2</td>
            <td style=" text-align: center;">{{ $sisa_cuti_N2 }}</td>
            <td>{{ $keterangan_N2 }}</td>
            <td style="width:30%;">4. CUTI MELAHIRKAN</td>
            <td style="width:20%; text-align: center;">
                @if($jenis_cuti === 'melahirkan')
                {{ $lama_cuti }} Hari
                @endif
            </td>
        </tr>
        <tr>
            <td style="text-align: center;">N-1</td>
            <td style="text-align: center;">{{ $sisa_cuti_N1 }}</td>
            <td>{{ $keterangan_N1 }}</td>
            <td style="width:30%;">5. CUTI ALASAN PENTING</td>
            <td style="width:20%; text-align: center;">
                @if($jenis_cuti === 'alasan_penting')
                {{ $lama_cuti }} Hari
                @endif
            </td>
        </tr>
        <tr>
            <td style="text-align: center;">N</td>
            <td style="text-align: center;">{{ $sisa_cuti }}</td>
            <td>{{ $keterangan_N }}</td>
            <td style="width:30%;">6. CUTI DILUAR TANGGUNGAN NEGARA</td>
            <td style="width:20%; text-align: center;">
                @if($jenis_cuti === 'diluar_tanggungan_negara')
                {{ $lama_cuti }} Hari
                @endif
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <td colspan="2" class="bold">VI. ALAMAT SELAMA MENJALANKAN CUTI</td>
        </tr>
        <tr>
            <td style="width: 65%; text-align: center; vertical-align: middle;">
                {{ $alamat_cuti }}
            </td>

            <td style="width: 65%; vertical-align: top; padding: 0;">
                <table class="no-border" style="width: 100%; margin-bottom: 0;">
                    <tr class="no-border">
                        <td class="no-border" style="border-bottom: 1px solid black; padding: 3px; width: 30%;">Telp.
                        </td>
                        <td class="no-border" style="border-bottom: 1px solid black; padding: 3px;">{{ $telepon }}</td>
                    </tr>
                    <tr class="no-border">
                        <td colspan="2" class="no-border" style="text-align: center; padding-top: 5px;">
                            Hormat saya,
                        </td>
                    </tr>
                    <tr class="no-border">
                        <td colspan="2" class="no-border" style="height: 40px;"></td>
                    </tr>
                    <tr class="no-border">
                        <td colspan="2" class="no-border" style="text-align: center;">
                            ({{ $pegawai['nama'] }})<br>
                            NIP. {{ $pegawai['nip'] }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table style="margin-bottom: 5px;">
        {{-- Baris Judul --}}
        <tr>
            <td colspan="4" class="bold">VII. PERTIMBANGAN ATASAN LANGSUNG **</td>
        </tr>
        {{-- Baris Pilihan Status --}}
        <tr>
            <td class="center" style="width:25%;">DISETUJUI**</td>
            <td class="center" style="width:25%;">PERUBAHAN**</td>
            <td class="center" style="width:25%;">DITANGGUHKAN**</td>
            <td class="center" style="width:25%;">TIDAK DISETUJUI**</td>
        </tr>
        {{-- Baris Checkbox --}}
        <tr>
            <td style="height:15px;" class="center">
                @if($status_atasan === 'disetujui')
                <img src="{{ public_path('img/mark.png') }}" class="checkmark">
                @endif
            </td>
            <td class="center">
                @if($status_atasan === 'perubahan')
                <img src="{{ public_path('img/mark.png') }}" class="checkmark">
                @endif
            </td>
            <td class="center">
                @if($status_atasan === 'ditangguhkan')
                <img src="{{ public_path('img/mark.png') }}" class="checkmark">
                @endif
            </td>
            <td class="center">
                @if($status_atasan === 'tidak disetujui' || $status_atasan === 'ditolak')
                <img src="{{ public_path('img/mark.png') }}" class="checkmark">
                @endif
            </td>
        </tr>
        {{-- Baris Alasan dan Tanda Tangan --}}
        <tr>
            <td style="min-height: 60px; vertical-align: top;" colspan="2">
                <strong>Keterangan Alasan:</strong> {{ $alasan_atasan ?? '-' }}
            </td>
            <td style="text-align: center; vertical-align: middle;" colspan="2">
                <b>ATASAN,</b>
                <div style="height: 40px;"></div>
                ({{ $atasan['nama'] }})<br>
                NIP. {{ $atasan['nip'] }}
            </td>
    </table>

    <table>
        {{-- Baris Judul --}}
        <tr>
            <td colspan="4" class="bold">VIII. KEPUTUSAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI **</td>
        </tr>
        {{-- Baris Pilihan Status --}}
        <tr>
            <td class="center" style="width:25%;">DISETUJUI**</td>
            <td class="center" style="width:25%;">PERUBAHAN**</td>
            <td class="center" style="width:25%;">DITANGGUHKAN**</td>
            <td class="center" style="width:25%;">TIDAK DISETUJUI**</td>
        </tr>
        {{-- Baris Checkbox --}}
        <tr>
            <td style="height:15px;" class="center">
                @if($status_pejabat === 'disetujui')
                <img src="{{ public_path('img/mark.png') }}" class="checkmark">
                @endif
            </td>
            <td class="center">
                @if($status_pejabat === 'perubahan')
                <img src="{{ public_path('img/mark.png') }}" class="checkmark">
                @endif
            </td>
            <td class="center">
                @if($status_pejabat === 'ditangguhkan')
                <img src="{{ public_path('img/mark.png') }}" class="checkmark">
                @endif
            </td>
            <td class="center">
                @if($status_pejabat === 'tidak disetujui' || $status_pejabat === 'ditolak')
                <img src="{{ public_path('img/mark.png') }}" class="checkmark">
                @endif
            </td>
        </tr>
        {{-- Baris Alasan dan Tanda Tangan --}}
        <tr>
            <td style="min-height: 60px; vertical-align: top;" colspan="2">
                <strong>Keterangan Alasan:</strong> {{ $alasan_pejabat ?? '-' }}
            </td>
            <td style="text-align: center; vertical-align: middle;" colspan="2">
                <b>KETUA,</b>
                <div style="height: 40px;"></div>
                ({{ $ketua['nama'] ?? $atasan['nama'] }})<br>
                NIP. {{ $ketua['nip'] ?? $atasan['nip'] }}
            </td>
        </tr>
    </table>

</body>

</html>