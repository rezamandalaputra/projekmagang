<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KetuaController extends Controller
{
    // 👉 Data dummy dipisah ke method terpisah
    private function getDummyCuti()
{
    return collect([
        (object)[
            'id' => 1,
            'user' => (object)['name' => 'Irfan Dwi Afandi'],
            'jenis_cuti' => 'Cuti Tahunan',
            'tanggal_mulai' => '2025-09-01',
            'tanggal_selesai' => '2025-09-05',
            'status' => 'Menunggu',          // Status Ketua
            'status_atasan' => 'Menunggu',   // Status Atasan
            'status_petugas' => 'Menunggu',  // Status Petugas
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


    // 👉 Halaman utama Ketua
    public function indexDummy()
    {
        $cutiPending = $this->getDummyCuti();

        // Hitungan tambahan (jaga-jaga kalau mau ditampilkan)
        $totalCuti = $cutiPending->count();
        $cutiDisetujui = $cutiPending->where('status', 'Disetujui')->count();
        $cutiMenunggu = $cutiPending->where('status', 'Menunggu')->count();

        return view('dashboard.ketua', compact('cutiPending', 'totalCuti', 'cutiDisetujui', 'cutiMenunggu'));
    }

    // 👉 Detail cuti
    public function detailKetua($id)
    {
        $cutiList = $this->getDummyCuti();
        $cuti = $cutiList->firstWhere('id', $id);

        if (!$cuti) {
            return redirect()->route('ketua')->with('error', 'Data cuti tidak ditemukan.');
        }

        return view('dashboard.detailketua', compact('cuti'));
    }

    // 👉 Approve cuti
    public function approve($id)
    {
        // Nanti tinggal update status di DB
        return redirect()->route('ketua')->with('success', 'Cuti telah disetujui oleh Ketua.');
    }

    // 👉 Reject cuti
    public function reject(Request $request, $id)
    {
        $alasan = $request->alasan;
        return redirect()->route('ketua')->with('error', "Cuti ditolak oleh Ketua. Alasan: $alasan");
    }
}
