<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuti; // jangan lupa ini

class RiwayatController extends Controller
{
    // ======================
    // Data dari database
    // ======================
    public function index(Request $request)
    {
        $tahun = $request->query('tahun');

        $semuaCuti = Cuti::with('user')
            ->when($tahun, function ($query, $tahun) {
                return $query->whereYear('created_at', $tahun);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.riwayat', compact('semuaCuti'));
    }

    // ======================
    // Data dummy untuk testing
    // ======================
    public function riwayatDummy(Request $request)
{
    $tahunFilter = $request->query('tahun');

    // Data dummy mulai 2021 sampai 2025
    $semuaCuti = collect([
        (object)[
            'id' => 1,
            'user' => (object)['name' => 'Irfan Dwi Afandi', 'nip' => '199001012015031001'],
            'jenis_cuti' => 'Cuti Tahunan',
            'created_at' => '2021-05-10',
            'tanggal_mulai' => '2021-05-15',
            'tanggal_selesai' => '2021-05-20',
            'status' => 'Disetujui',
        ],
        (object)[
            'id' => 2,
            'user' => (object)['name' => 'Siti Nurhaliza', 'nip' => '199002022015032002'],
            'jenis_cuti' => 'Cuti Sakit',
            'created_at' => '2022-08-12',
            'tanggal_mulai' => '2022-08-12',
            'tanggal_selesai' => '2022-08-15',
            'status' => 'Disetujui',
        ],
        (object)[
            'id' => 3,
            'user' => (object)['name' => 'Budi Santoso', 'nip' => '199003032015033003'],
            'jenis_cuti' => 'Cuti Penting',
            'created_at' => '2023-03-05',
            'tanggal_mulai' => '2023-03-05',
            'tanggal_selesai' => '2023-03-08',
            'status' => 'Ditolak',
        ],
        (object)[
            'id' => 4,
            'user' => (object)['name' => 'Rina Melati', 'nip' => '199004042015044004'],
            'jenis_cuti' => 'Cuti Tahunan',
            'created_at' => '2024-07-20',
            'tanggal_mulai' => '2024-07-25',
            'tanggal_selesai' => '2024-07-30',
            'status' => 'Menunggu',
        ],
        (object)[
            'id' => 5,
            'user' => (object)['name' => 'Agus Santoso', 'nip' => '199005052015055005'],
            'jenis_cuti' => 'Cuti Sakit',
            'created_at' => '2025-09-01',
            'tanggal_mulai' => '2025-09-01',
            'tanggal_selesai' => '2025-09-05',
            'status' => 'Menunggu',
        ],
    ]);

    // Filter berdasarkan tahun jika ada
    if ($tahunFilter) {
        $semuaCuti = $semuaCuti->filter(function($cuti) use ($tahunFilter) {
            return date('Y', strtotime($cuti->created_at)) == $tahunFilter;
        });
    }

    return view('dashboard.riwayat', ['semuaCuti' => $semuaCuti]);
}


    // ======================
    // Detail dummy
    // ======================
    public function detail($id)
{
    $cuti = collect([
        (object)[
            'id' => 1,
            'user' => (object)['name' => 'Irfan Dwi Afandi', 'nip' => '199001012015031001'],
            'jenis_cuti' => 'Cuti Tahunan',
            'created_at' => '2021-05-10',
            'tanggal_mulai' => '2021-05-15',
            'tanggal_selesai' => '2021-05-20',
            'status' => 'Disetujui',
            'alasan' => 'Liburan keluarga',
            'alamat' => 'Jakarta',
            'status_petugas' => 'Disetujui',
            'status_atasan' => 'Disetujui',
            'status_ketua' => 'Disetujui',
        ],
        (object)[
            'id' => 2,
            'user' => (object)['name' => 'Siti Nurhaliza', 'nip' => '199002022015032002'],
            'jenis_cuti' => 'Cuti Sakit',
            'created_at' => '2022-08-12',
            'tanggal_mulai' => '2022-08-12',
            'tanggal_selesai' => '2022-08-15',
            'status' => 'Disetujui',
            'alasan' => 'Sakit demam',
            'alamat' => 'Bandung',
            'status_petugas' => 'Disetujui',
            'status_atasan' => 'Disetujui',
            'status_ketua' => 'Disetujui',
        ],
        (object)[
            'id' => 3,
            'user' => (object)['name' => 'Budi Santoso', 'nip' => '199003032015033003'],
            'jenis_cuti' => 'Cuti Penting',
            'created_at' => '2023-03-05',
            'tanggal_mulai' => '2023-03-05',
            'tanggal_selesai' => '2023-03-08',
            'status' => 'Ditolak',
            'alasan' => 'Acara keluarga',
            'alamat' => 'Surabaya',
            'status_petugas' => 'Ditolak',
            'status_atasan' => 'Ditolak',
            'status_ketua' => 'Ditolak',
        ],
        (object)[
            'id' => 4,
            'user' => (object)['name' => 'Rina Melati', 'nip' => '199004042015044004'],
            'jenis_cuti' => 'Cuti Tahunan',
            'created_at' => '2024-07-20',
            'tanggal_mulai' => '2024-07-25',
            'tanggal_selesai' => '2024-07-30',
            'status' => 'Menunggu',
            'alasan' => 'Liburan panjang',
            'alamat' => 'Medan',
            'status_petugas' => 'Menunggu',
            'status_atasan' => 'Menunggu',
            'status_ketua' => 'Menunggu',
        ],
        (object)[
            'id' => 5,
            'user' => (object)['name' => 'Agus Santoso', 'nip' => '199005052015055005'],
            'jenis_cuti' => 'Cuti Sakit',
            'created_at' => '2025-09-01',
            'tanggal_mulai' => '2025-09-01',
            'tanggal_selesai' => '2025-09-05',
            'status' => 'Menunggu',
            'alasan' => 'Sakit ringan',
            'alamat' => 'Jakarta',
            'status_petugas' => 'Menunggu',
            'status_atasan' => 'Menunggu',
            'status_ketua' => 'Menunggu',
        ],
    ])->firstWhere('id', $id);

    return view('dashboard.detailriwayat', compact('cuti'));
}

}
