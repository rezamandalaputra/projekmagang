<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Cuti;
use Illuminate\Http\Request;

class CutiController extends Controller
{
    public function setujui($id)
    {
        // logika update status cuti jadi disetujui
        // contoh:
        // $cuti = Cuti::findOrFail($id);
        // $cuti->status = 'Disetujui';
        // $cuti->save();

        return redirect()->back()->with('success', 'Cuti berhasil disetujui');
    }

    public function tolak(Request $request, $id)
    {
        // logika update status cuti jadi ditolak
        // $cuti = Cuti::findOrFail($id);
        // $cuti->status = 'Ditolak';
        // $cuti->alasan_tolak = $request->alasan;
        // $cuti->save();

        return redirect()->back()->with('error', 'Cuti ditolak');
    }

    public function download($id)
{
    $cuti = Cuti::with('user')->findOrFail($id);

    // Contoh: generate PDF pakai dompdf
    $pdf = Pdf::loadView('cuti.pdf', compact('cuti'));
    return $pdf->download('cuti_'.$cuti->id.'.pdf');
}

}
