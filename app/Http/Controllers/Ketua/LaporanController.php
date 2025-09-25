<?php

namespace App\Http\Controllers\Ketua;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $laporanCuti = $this->getDummyCuti();

        // Filter
        if ($request->filled('bulan')) {
            $laporanCuti = $laporanCuti->filter(fn($cuti) =>
                Carbon::parse($cuti->created_at)->month == $request->bulan
            );
        }

        if ($request->filled('jenis_cuti')) {
            $jenis = strtolower($request->jenis_cuti);
            $laporanCuti = $laporanCuti->filter(fn($cuti) =>
                str_contains(strtolower($cuti->jenis_cuti), $jenis)
            );
        }

        if ($request->filled('status_cuti')) {
            $statusKey = strtolower($request->status_cuti);
            $laporanCuti = $laporanCuti->filter(fn($cuti) =>
                strtolower($cuti->status) == $statusKey
            );
        }

        return view('ketua.laporan', [ 
         'laporanCuti' => $laporanCuti->values()
    ]);
    }

    private function getDummyCuti()
    {
        return collect([
            (object)[
                'id' => 1,
                'user' => (object)['nama' => 'Budi Santoso','nip' => '1987654321'],
                'jenis_cuti' => 'Cuti Tahunan',
                // ...
            ],
            // tambahkan data lainnya seperti yg sudah ada...
        ]);
    }

    public function show($id)
{
    $cuti = $this->getDummyCuti()->firstWhere('id', $id);

    if (!$cuti) {
        abort(404, 'Data cuti tidak ditemukan');
    }

    // BENAR: Ubah agar mencari view di dalam folder 'ketua'
    return view('ketua.detaillaporan', compact('cuti'));
}

    public function destroy($id)
    {
        // Karena ini dummy, kita tidak benar-benar hapus.
        // Kalau pakai DB: Cuti::findOrFail($id)->delete();
        return redirect()->route('laporan')
            ->with('success', 'Data cuti berhasil dihapus (dummy)');
    }
}