<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AtasanController extends Controller
{
    // Data dummy cuti
    private function indexDummy()
    {
        return collect([
            (object)[
                'id' => 1,
                'user' => (object)['name' => 'Irfan Dwi Afandi'],
                'jenis_cuti' => 'Cuti Tahunan',
                'tanggal_mulai' => '2025-09-01',
                'tanggal_selesai' => '2025-09-05',
                'status' => 'Menunggu',
                'status_atasan' => 'Menunggu',
                'status_petugas' => 'Menunggu',
                'alasan' => 'Liburan keluarga',
                'alamat' => 'Jakarta'
            ],
            (object)[
                'id' => 2,
                'user' => (object)['name' => 'Siti Nurhaliza'],
                'jenis_cuti' => 'Cuti Sakit',
                'tanggal_mulai' => '2025-09-10',
                'tanggal_selesai' => '2025-09-12',
                'status' => 'Disetujui',
                'status_atasan' => 'Disetujui',
                'status_petugas' => 'Disetujui',
                'alasan' => 'Demam tinggi',
                'alamat' => 'Bandung'
            ],
            (object)[
                'id' => 3,
                'user' => (object)['name' => 'Budi Santoso'],
                'jenis_cuti' => 'Cuti Penting',
                'tanggal_mulai' => '2025-09-15',
                'tanggal_selesai' => '2025-09-18',
                'status' => 'Ditolak',
                'status_atasan' => 'Disetujui',
                'status_petugas' => 'Ditolak',
                'alasan' => 'Urusan keluarga mendadak',
                'alamat' => 'Surabaya'
            ],
            (object)[
                'id' => 4,
                'user' => (object)['name' => 'Dewi Lestari'],
                'jenis_cuti' => 'Cuti Tahunan',
                'tanggal_mulai' => '2025-09-20',
                'tanggal_selesai' => '2025-09-25',
                'status' => 'Menunggu',
                'status_atasan' => 'Disetujui',
                'status_petugas' => 'Menunggu',
                'alasan' => 'Liburan panjang',
                'alamat' => 'Yogyakarta'
            ],
            (object)[
                'id' => 5,
                'user' => (object)['name' => 'Andi Saputra'],
                'jenis_cuti' => 'Cuti Penting',
                'tanggal_mulai' => '2025-10-01',
                'tanggal_selesai' => '2025-10-03',
                'status' => 'Disetujui',
                'status_atasan' => 'Ditolak',
                'status_petugas' => 'Menunggu',
                'alasan' => 'Urusan keluarga',
                'alamat' => 'Malang'
            ],
        ]);
    }

    // Halaman utama atasan -> daftar semua cuti
    public function indexAtasan()
    {
        $cutiPending = $this->indexDummy(); // atau filter jika mau hanya pending
        return view('dashboard.atasan', compact('cutiPending'));
    }

    public function detailAtasan($id)
    {
        $cutiList = $this->indexDummy();
        $cuti = $cutiList->firstWhere('id', $id);

        if (!$cuti) {
            return redirect()->route('atasan')->with('error', 'Data cuti tidak ditemukan.');
        }

        return view('dashboard.detailatasan', compact('cuti'));
    }

    public function approve($id)
    {
        return redirect()->route('atasan')->with('success', 'Cuti telah disetujui.');
    }

    public function reject(Request $request, $id)
    {
        $alasan = $request->alasan;
        return redirect()->route('atasan')->with('error', "Cuti ditolak. Alasan: $alasan");
    }
}
