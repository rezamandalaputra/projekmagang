<?php

namespace App\Http\Controllers;

use App\Models\Cuti;
use App\Models\ApprovalCuti;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class DetailController extends Controller
{
    protected $jatahCutiController;

    public function __construct()
    {
        $this->jatahCutiController = app(\App\Http\Controllers\JatahCutiController::class);
    }

    /**
     * Menampilkan detail cuti (untuk semua role: pegawai, petugas, atasan).
     */
    public function showDetailCuti(Cuti $cuti)
{
    $user = Auth::user();

    abort_unless($cuti->nip === $user->nip, 403);

    $cuti->load(['approvals.approver']);

    $statusMap = [
        'pending' => 'Menunggu',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'dibatalkan' => 'Dibatalkan'
    ];

    $jenisCutiMap = [
        'tahunan' => 'Cuti Tahunan',
        'besar' => 'Cuti Besar',
        'sakit' => 'Cuti Sakit',
        'melahirkan' => 'Cuti Melahirkan',
        'alasan_penting' => 'Cuti Alasan Penting',
        'diluar_tanggungan_negara' => 'Cuti Diluar Tanggungan Negara'
    ];

    $cuti->status_display = $statusMap[$cuti->status] ?? $cuti->status;
    $cuti->jenis_cuti_display = $jenisCutiMap[$cuti->jenis_cuti] ?? $cuti->jenis_cuti;

    // hitung lama cuti
    $tanggalMulai = \Carbon\Carbon::parse($cuti->tanggal_mulai);
    $tanggalSelesai = \Carbon\Carbon::parse($cuti->tanggal_selesai);

    $lamaCuti = 0;
    $periode = \Carbon\Carbon::parse($tanggalMulai)->toPeriod($tanggalSelesai);
    foreach ($periode as $tanggal) {
        if ($tanggal->isWeekday()) $lamaCuti++;
    }

    $cuti->lama_cuti = $lamaCuti;

    $tahunCuti = date('Y', strtotime($cuti->tanggal_mulai));
    $jatahCutiResult = $this->jatahCutiController->getJatahCutiInfo($user->nip, $tahunCuti);
    $jatahCuti = $jatahCutiResult['success'] ? $jatahCutiResult['data'] : null;

    return view('detail_cuti', compact('cuti', 'user', 'jatahCuti'));

}


    /**
     * Download PDF cuti (untuk semua role)
     */
    public function downloadPdf(Cuti $cuti)
    {
        $user = Auth::user();

        if ($cuti->nip !== $user->nip && !in_array($user->role, ['petugas', 'atasan'])) {
            abort(403);
        }

        $cuti->load(['approval_cuti.approver']);

        $tahunCuti = date('Y', strtotime($cuti->tanggal_mulai));
        $jatahCutiResult = $this->jatahCutiController->getJatahCutiInfo($user->nip, $tahunCuti);
        $jatahCuti = $jatahCutiResult['success'] ? $jatahCutiResult['data'] : null;

        $pdf = Pdf::loadView('cuti.pdf', compact('cuti', 'user', 'jatahCuti'));
        return $pdf->download('Formulir_Cuti_' . $user->nama . '_' . $cuti->uuid . '.pdf');
    }

    /**
     * Membatalkan cuti (hanya jika status masih pending)
     */
// ===== GANTI METHOD batalkanAtauSesuaikanCuti DI DashboardController.php =====

public function batalkanAtauSesuaikanCuti(Cuti $cuti)
{
    $user = Auth::user();

    if ($cuti->nip !== $user->nip) {
        return redirect()->route('pegawai.dashboard')->with('error', 'Akses ditolak.');
    }

    // --- SKENARIO 1: CUTI MASIH PENDING ---
    if ($cuti->status === 'pending') {
        $cuti->delete(); // Hapus data dari tabel
        return redirect()->route('pegawai.dashboard')->with('success', 'Pengajuan cuti berhasil dihapus.');
    }

    // --- SKENARIO 2: CUTI SUDAH DISETUJUI ---
    if ($cuti->status === 'disetujui') {
        DB::beginTransaction();
        try {
            $today = now()->startOfDay();
            $tanggalMulai = Carbon::parse($cuti->tanggal_mulai)->startOfDay();
            $tanggalSelesaiAsli = Carbon::parse($cuti->tanggal_selesai)->startOfDay();
            $hariAwalDiajukan = $cuti->lama_cuti;
            
            if ($today->lt($tanggalMulai)) {
                // === CUTI BELUM DIMULAI - BATALKAN SEPENUHNYA ===
                if ($cuti->jatah_dikurangi) {
                    Log::info('Mengembalikan jatah cuti untuk cuti ID: ' . $cuti->id);
                    $result = $this->jatahCutiController->kembalikanJatahCuti($cuti->id);
                    if (!$result['success']) {
                        DB::rollBack();
                        Log::error('Gagal mengembalikan jatah: ' . $result['message']);
                        return redirect()->route('pegawai.dashboard')->with('error', 'Gagal membatalkan: ' . $result['message']);
                    }
                    Log::info('Jatah berhasil dikembalikan: ' . $result['message']);
                }
                
                $cuti->delete(); // Hapus data cuti sepenuhnya
                $pesanSukses = "Cuti berhasil dibatalkan sepenuhnya. {$hariAwalDiajukan} hari telah dikembalikan ke jatah cuti Anda.";
                
            } elseif ($today->between($tanggalMulai, $tanggalSelesaiAsli)) {
                // === CUTI SEDANG BERJALAN - SESUAIKAN ===
                $tanggalEfektifSelesai = $today->copy()->subDay();
                $hariTerpakai = 0;
                
                // Hitung hari yang sudah terpakai
                if ($tanggalEfektifSelesai->gte($tanggalMulai)) {
                     $periodeTerpakai = CarbonPeriod::create($tanggalMulai, $tanggalEfektifSelesai);
                     foreach ($periodeTerpakai as $tanggal) {
                         if ($tanggal->isWeekday()) $hariTerpakai++;
                     }
                }

                if ($hariTerpakai >= $hariAwalDiajukan) {
                    DB::rollBack();
                    return redirect()->route('pegawai.dashboard')->with('info', 'Cuti tidak dapat disesuaikan karena semua hari telah terpakai.');
                }
                
                $hariUntukDikembalikan = $hariAwalDiajukan - $hariTerpakai;
                
                // Kembalikan sebagian jatah cuti
                if ($hariUntukDikembalikan > 0 && $cuti->jatah_dikurangi) {
                    Log::info("Mengembalikan {$hariUntukDikembalikan} hari dari total {$hariAwalDiajukan} hari");
                    $result = $this->jatahCutiController->kembalikanJatahCutiManual($cuti->id, $hariUntukDikembalikan);
                    if (!$result['success']) {
                        DB::rollBack();
                        Log::error('Gagal menyesuaikan: ' . $result['message']);
                        return redirect()->route('pegawai.dashboard')->with('error', 'Gagal menyesuaikan: ' . $result['message']);
                    }
                    Log::info('Sebagian jatah berhasil dikembalikan: ' . $result['message']);
                }
                
                // Update data cuti
                $cuti->lama_cuti = $hariTerpakai;
                $cuti->tanggal_selesai = $hariTerpakai > 0 ? $tanggalEfektifSelesai->toDateString() : $cuti->tanggal_mulai;
                $cuti->status = 'disesuaikan';
                $cuti->alasan .= "\n\n[PENYESUAIAN] Disesuaikan oleh pegawai pada " . now()->format('d/m/Y H:i') . ". Kembali bekerja lebih awal.";
                $cuti->save();
                
                $pesanSukses = "Cuti berhasil disesuaikan! Anda menggunakan {$hariTerpakai} hari, dan {$hariUntukDikembalikan} hari telah dikembalikan ke jatah cuti.";
                
            } else {
                // Cuti sudah selesai
                DB::rollBack();
                return redirect()->route('pegawai.dashboard')->with('error', 'Cuti yang sudah selesai tidak dapat dibatalkan.');
            }
            
            DB::commit();
            return redirect()->route('pegawai.dashboard')->with('success', $pesanSukses);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saat membatalkan/menyesuaikan cuti: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect()->route('pegawai.dashboard')->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    return redirect()->route('pegawai.dashboard')->with('error', 'Cuti dengan status "' . $cuti->status . '" tidak dapat dibatalkan.');
}



    /**
     * Mendapatkan redirect dashboard sesuai role
     */
   private function getDashboardRoute()
{
    $role = Auth::user()->role;

    return match ($role) {
        'pegawai'      => route('pegawai.dashboard'),
        'petugas_cuti' => route('petugas.dashboard'), // Pastikan nama role konsisten
        'atasan'       => route('atasan.dashboard'),
        default        => route('login'), 
    };
}
 /**
 * Mengajukan pembatalan untuk cuti yang sedang berjalan.
 * @param int $id ID dari cuti
 */
// public function ajukanPembatalanCuti($id)
// {
//     $user = Auth::user();
//     $cuti = Cuti::findOrFail($id);

//     // Otorisasi: Pastikan cuti ini milik user
//     if ($cuti->nip !== $user->nip) {
//         return redirect()->back()->with('error', 'Akses ditolak.');
//     }

//     // Validasi: Hanya cuti yang disetujui dan sedang berjalan yang bisa diajukan pembatalan
//     $today = now()->startOfDay();
//     $tanggalMulai = \Carbon\Carbon::parse($cuti->tanggal_mulai)->startOfDay();
//     $tanggalSelesai = \Carbon\Carbon::parse($cuti->tanggal_selesai)->startOfDay();

//     if ($cuti->status !== 'disetujui' || !$today->between($tanggalMulai, $tanggalSelesai)) {
//         return redirect()->back()->with('error', 'Hanya cuti yang sedang berjalan yang bisa diajukan pembatalan.');
//     }

//     // Ubah status untuk menandakan permintaan pembatalan
//     $cuti->status = 'menunggu_pembatalan';
//     $cuti->save();

//     // Di sini Anda bisa menambahkan notifikasi untuk Petugas Cuti

//     return redirect()->route('pegawai.dashboard')
//         ->with('success', 'Permintaan penyesuaian cuti telah berhasil diajukan kepada Petugas Cuti.');
// }
}