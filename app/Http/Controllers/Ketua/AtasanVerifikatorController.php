<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cuti;

// 🔥 PERBAIKAN: Ubah nama class menjadi unik
class KetuaAtasanController extends Controller
{
    // 👉 Data dummy dipisah biar rapi
    private function getDummyCuti()
    {
        return collect([
            (object)[
                'id' => 1,
                'user' => (object)[
                    'name' => 'Irfan Dwi Afandi',
                    'nip' => '199001012015031001',
                    'jabatan' => 'Staff Administrasi',
                    'gol_ruang' => 'III/a'
                ],
                'jenis_cuti' => 'Cuti Tahunan',
                'tanggal_pengajuan' => '2025-08-28',
                'tanggal_mulai' => '2025-09-01',
                'tanggal_selesai' => '2025-09-05',
                'status' => 'Menunggu',
                'status_atasan' => 'Menunggu',
                'status_petugas' => 'Menunggu',
                'alasan' => 'Liburan keluarga',
                'alamat' => 'Jakarta',
                'catatan_atasan' => null,
            ],
            // ...data dummy lainnya bisa ditambahkan di sini...
        ]);
    }
    
    // 👉 Halaman utama Atasan
    public function indexDummy()
    {
        // [PERBAIKAN] Ambil data user yang sedang login
        $user = Auth::user();

        $cutiPending = $this->getDummyCuti();

        $totalCuti = $cutiPending->count();
        $cutiDisetujui = $cutiPending->where('status_atasan', 'Disetujui')->count();
        $cutiDitolak = $cutiPending->where('status_atasan', 'Ditolak')->count();
        $cutiMenunggu = $cutiPending->where('status_atasan', 'Menunggu')->count();

        return view('atasan.dashboard', compact(
            'user', // <-- [PERBAIKAN] Tambahkan variabel user di sini
            'cutiPending',
            'totalCuti',
            'cutiDisetujui',
            'cutiDitolak',
            'cutiMenunggu'
        ));
    }
    
    // 👉 Detail cuti versi Atasan
    public function detailAtasan($id)
    {
        $cutiList = $this->getDummyCuti();
        $cuti = $cutiList->firstWhere('id', $id);

        if (!$cuti) {
            return redirect()->route('atasan')->with('error', 'Data cuti tidak ditemukan.');
        }

        return view('dashboard.detailatasan', compact('cuti'));
    }

    // 👉 Approve cuti oleh Atasan
    public function approve($id, Request $request)
    {
        $catatan = $request->catatan_atasan ?? 'Disetujui tanpa catatan';
        return redirect()->route('atasan')
            ->with('success', "Cuti ID $id telah disetujui. Catatan: $catatan");
    }

    // 👉 Reject cuti oleh Atasan
    public function reject($id, Request $request)
    {
        $alasan = $request->catatan_atasan ?? 'Ditolak tanpa alasan';
        return redirect()->route('atasan')
            ->with('error', "Cuti ID $id ditolak. Catatan: $alasan");
    }
}