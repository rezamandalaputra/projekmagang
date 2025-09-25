<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Http\Controllers\JatahCutiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cuti;
use App\Models\User;
use App\Models\ApprovalCuti;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\CarbonPeriod;

class DashboardController extends Controller
{
     protected $jatahCutiController;

    public function __construct(JatahCutiController $jatahCutiController)
    {
        $this->jatahCutiController = $jatahCutiController;
    }

    public function index()
    {
        $user = Auth::user();
        
        $riwayatCuti = Cuti::where('nip', $user->nip)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($cuti) {
                $statusMap = [
                    'pending' => 'Menunggu',
                    'disetujui' => 'Disetujui',
                    'ditolak' => 'Ditolak',
                    'dibatalkan' => 'Dibatalkan Penuh',
                    'disesuaikan' => 'Disesuaikan (Selesai)',
                    'menunggu_pembatalan' => 'Menunggu Pembatalan',
                    'ditangguhkan' => 'Ditangguhkan'
                ];
                $jenisCutiMap = [
                    'tahunan' => 'Cuti Tahunan',
                    'besar' => 'Cuti Besar',
                    'sakit' => 'Cuti Sakit',
                    'melahirkan' => 'Cuti Melahirkan',
                    'alasan_penting' => 'Cuti Alasan Penting',
                    'diluar_tanggungan_negara' => 'Cuti Diluar Tanggungan Negara'
                ];
                $cuti->status_display = $statusMap[$cuti->status] ?? ucfirst($cuti->status);
                $cuti->jenis_cuti_display = $jenisCutiMap[$cuti->jenis_cuti] ?? ucfirst($cuti->jenis_cuti);
                return $cuti;
            });

        $tahunSekarang = date('Y');
        $jatahCutiResult = $this->jatahCutiController->getJatahCutiInfo($user->nip, $tahunSekarang);
        if (!$jatahCutiResult['success']) {
            $resetResult = $this->jatahCutiController->resetJatahCutiTahunan($user->nip, $tahunSekarang);
            if ($resetResult['success']) {
                $jatahCutiResult = $this->jatahCutiController->getJatahCutiInfo($user->nip, $tahunSekarang);
            }
        }
        $jatahCuti = $jatahCutiResult['success'] ? $jatahCutiResult['data'] : null;
        
        $totalCutiTerpakai = Cuti::where('nip', $user->nip)
            ->whereIn('status', ['disetujui', 'disesuaikan'])->where('jatah_dikurangi', true)
            ->whereYear('tanggal_mulai', $tahunSekarang)->sum('lama_cuti');
        $sisaCutiTahunan = $jatahCuti ? $jatahCuti['total_sisa'] : 0;
        $cutiMenunggu = Cuti::where('nip', $user->nip)->where('status', 'pending')->count();

        return view('pegawai.dashboard', compact('user', 'riwayatCuti', 'sisaCutiTahunan', 'totalCutiTerpakai', 'cutiMenunggu', 'jatahCuti'));
    }


    public function createCuti()
    {
        $user = Auth::user();
        $tahunSekarang = date('Y');
        $jatahCutiResult = $this->jatahCutiController->getJatahCutiInfo($user->nip, $tahunSekarang);
        $jatahCuti = $jatahCutiResult['success'] ? $jatahCutiResult['data'] : null;
        return view('pegawai.ajukan_cuti', compact('user', 'jatahCuti'));
    }

    /**
     * Menyimpan pengajuan cuti baru dengan validasi jatah yang lebih akurat.
     */
    public function storeCuti(Request $request)
    {
        // ... (Kode storeCuti Anda tidak perlu diubah, biarkan seperti semula)
        $user = Auth::user();

        $request->validate([
            'jenis_cuti' => 'required|in:tahunan,besar,sakit,melahirkan,alasan_penting,diluar_tanggungan_negara',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alamat' => 'required|string|max:500',
            'alasan' => 'required|string|max:500',
        ]);

        $tanggalMulai = Carbon::parse($request->tanggal_mulai);
        $tanggalSelesai = Carbon::parse($request->tanggal_selesai);

        $lamaCuti = 0;
        $periode = Carbon::parse($tanggalMulai)->toPeriod($tanggalSelesai);
        foreach ($periode as $tanggal) {
            if ($tanggal->isWeekday()) {
                $lamaCuti++;
            }
        }

    Log::info('Calculated leave duration (exclude weekends):', ['lama_cuti' => $lamaCuti]);

    // Validasi sisa cuti menggunakan JatahCutiController
$tahunCuti = date('Y', strtotime($request->tanggal_mulai));
$jatahCutiResult = $this->jatahCutiController->getJatahCutiInfo($user->nip, $tahunCuti);

Log::info('Jatah cuti result:', $jatahCutiResult);

if (!$jatahCutiResult['success']) {
    Log::warning('Jatah cuti not found, creating new one');
    // Coba buat jatah cuti baru jika belum ada
    $resetResult = $this->jatahCutiController->resetJatahCutiTahunan($user->nip, $tahunCuti);
    if ($resetResult['success']) {
        $jatahCutiResult = $this->jatahCutiController->getJatahCutiInfo($user->nip, $tahunCuti);
    } else {
        return back()->withErrors(['jenis_cuti' => 'Data jatah cuti tidak dapat dibuat. Hubungi administrator.']);
    }
}

$totalSisaCuti = $jatahCutiResult['data']['total_sisa'] ?? 0;

if ($request->jenis_cuti === 'tahunan') {
    // ✅ Validasi biasa untuk cuti tahunan
    if ($totalSisaCuti < $lamaCuti) {
        return back()->withErrors([
            'jenis_cuti' => "Sisa cuti tidak mencukupi. Sisa cuti Anda: {$totalSisaCuti} hari, diperlukan: {$lamaCuti} hari."
        ]);
    }
}

if ($request->jenis_cuti === 'besar') {
    // ✅ Cuti besar juga butuh sisa cuti, tapi tidak perlu cek jumlah hari
    if ($totalSisaCuti <= 0) {
        return back()->withErrors([
            'jenis_cuti' => "Anda tidak memiliki sisa cuti sama sekali. Cuti besar tidak bisa diajukan."
        ]);
    }
}

    // Cek apakah ada cuti yang overlap dengan tanggal yang sama
    $cutiOverlap = Cuti::where('nip', $user->nip)
        ->where('status', '!=', 'ditolak')
        ->where(function($query) use ($request) {
            $query->whereBetween('tanggal_mulai', [$request->tanggal_mulai, $request->tanggal_selesai])
                  ->orWhereBetween('tanggal_selesai', [$request->tanggal_mulai, $request->tanggal_selesai])
                  ->orWhere(function($q) use ($request) {
                      $q->where('tanggal_mulai', '<=', $request->tanggal_mulai)
                        ->where('tanggal_selesai', '>=', $request->tanggal_selesai);
                  });
        })
        ->exists();

    if ($cutiOverlap) {
        return back()->withErrors([
            'tanggal_mulai' => 'Anda sudah memiliki pengajuan cuti pada tanggal tersebut.'
        ]);
    }

    try {
        DB::beginTransaction();
        
        Log::info('Starting to create cuti record');

        // Pastikan semua field required ada
        $cutiData = [
            'nip' => $user->nip,
            'tanggal_pengajuan' => now()->toDateString(),
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'lama_cuti' => $lamaCuti,
            'jenis_cuti' => $request->jenis_cuti,
            'alamat' => $request->alamat,
            'alasan' => $request->alasan,
            'status' => 'pending',
            'jatah_dikurangi' => false // Default belum mengurangi jatah
        ];

        Log::info('Cuti data to be inserted:', $cutiData);

        // Simpan data cuti
        $cuti = Cuti::create($cutiData);
        
        Log::info('Cuti created successfully with ID: ' . $cuti->id);

        // Buat approval workflow
        $this->createApprovalWorkflow($cuti->id);
        
        Log::info('Approval workflow created');

        DB::commit();

        return redirect()->route('pegawai.dashboard')
            ->with('success', 'Pengajuan cuti berhasil dikirim dan menunggu persetujuan!');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error saat mengajukan cuti: ' . $e->getMessage());
        Log::error('Stack trace: ' . $e->getTraceAsString());
        
        if (config('app.debug')) {
            return back()->withErrors([
                'error' => 'Error: ' . $e->getMessage()
            ]);
        }
        
        return back()->withErrors([
            'error' => 'Terjadi kesalahan sistem. Silakan coba lagi.'
        ]);
    }
}

    /**
     * Membuat workflow approval untuk cuti.
     */
     private function createApprovalWorkflow($cutiId)
{
    try {
        $approvers = [];

        // 🔹 Level 1: Petugas Cuti
        // NIP dibiarkan null dulu, nanti terisi saat ada petugas yang pertama approve
        $approvers[] = [
            'cuti_id' => $cutiId,
            'nip_approver' => null,
            'level' => 'petugas_cuti',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now()
        ];

        // 🔹 Level 2: Atasan
        $atasan = $this->getAtasan();
        if ($atasan) {
            $approvers[] = [
                'cuti_id' => $cutiId,
                'nip_approver' => null,
                'level' => 'atasan',
                'status' => 'waiting', // belum aktif, baru aktif setelah petugas approve
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        // 🔹 Level 3: Ketua
        $ketua = $this->getKetua();
        if ($ketua) {
            $approvers[] = [
                'cuti_id' => $cutiId,
                'nip_approver' => null,
                'level' => 'ketua',
                'status' => 'waiting', // baru aktif setelah atasan approve
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        // Insert semua approver
        if (!empty($approvers)) {
            Log::info('Creating approvers:', $approvers);
            ApprovalCuti::insert($approvers);
            Log::info('Approvers created successfully');
        } else {
            Log::warning('No approvers found for workflow');
        }

    } catch (\Exception $e) {
        Log::error('Error creating approval workflow: ' . $e->getMessage());
        throw $e; // biar ditangkap di parent method
    }
}
    /**
     * Helper methods untuk mendapatkan NIP approver
     */
    private function getPetugasCuti()
    {
        return User::where('role', 'petugas_cuti')->first()?->nip;
    }

    private function getAtasan()
    {
        return User::where('role', 'atasan')->first()?->nip;
    }

    private function getKetua()
    {
        return User::where('role', 'ketua')->first()?->nip;
    }

    /**
     * Melihat detail jatah cuti pegawai
     */
    public function lihatJatahCuti()
    {
        $user = Auth::user();
        $tahunSekarang = date('Y');
        
        $jatahCutiResult = $this->jatahCutiController->getJatahCutiInfo($user->nip, $tahunSekarang);
        
        if (!$jatahCutiResult['success']) {
            return redirect()->back()->with('error', $jatahCutiResult['message']);
        }

        $jatahCuti = $jatahCutiResult['data'];
        
        // Mendapatkan riwayat penggunaan cuti per bulan untuk chart
        $penggunaanPerBulan = Cuti::where('nip', $user->nip)
            ->where('status', 'disetujui')
            ->where('jatah_dikurangi', true)
            ->whereYear('tanggal_mulai', $tahunSekarang)
            ->selectRaw('MONTH(tanggal_mulai) as bulan, SUM(lama_cuti) as total_cuti')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return view('pegawai.jatah_cuti', compact('jatahCuti', 'penggunaanPerBulan', 'user'));
    }

    /**
     * Menampilkan form edit profil.
     */
    public function editProfil()
    {
        $user = Auth::user();
        return view('pegawai.edit_profil', compact('user'));
    }

    /**
     * Update profil pegawai.
     */
    public function updateProfil(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'no_telp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        try {
            // Update data user
            $user->nama = $request->nama;
            $user->no_telp = $request->no_telp;
            $user->alamat = $request->alamat;

            // Update password jika diisi
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            return redirect()->route('pegawai.dashboard')
                ->with('success', 'Profil berhasil diperbarui!');

        } catch (\Exception $e) {
            Log::error('Error update profil: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memperbarui profil.');
        }
    }
    //   public function batalkanCuti($id)
    // {
    //     $user = Auth::user();
    //     $cuti = Cuti::findOrFail($id);

    //     if ($cuti->nip !== $user->nip) {
    //         return redirect()->route('pegawai.dashboard')->with('error', 'Akses ditolak.');
    //     }

    //     // Kasus 1: Cuti masih PENDING
    //     if ($cuti->status === 'pending') {
    //         $cuti->delete(); // Langsung hapus record
    //         return redirect()->route('pegawai.dashboard')->with('success', 'Pengajuan cuti berhasil dibatalkan.');
    //     }

    //     // Kasus 2: Cuti sudah DISETUJUI tapi BELUM DIMULAI
    //     $today = now()->startOfDay();
    //     $tanggalMulai = Carbon::parse($cuti->tanggal_mulai)->startOfDay();
    //     if ($cuti->status === 'disetujui' && $today->lt($tanggalMulai)) {
    //         DB::beginTransaction();
    //         try {
    //             // Kembalikan jatah cuti jika sudah pernah dikurangi
    //             if ($cuti->jatah_dikurangi) {
    //                 $result = $this->jatahCutiController->kembalikanJatahCuti($cuti->id);
    //                 if (!$result['success']) {
    //                     DB::rollBack();
    //                     return redirect()->route('pegawai.dashboard')->with('error', 'Gagal membatalkan: ' . $result['message']);
    //                 }
    //             }

    //             $cuti->status = 'dibatalkan';
    //             $cuti->save();
    //             DB::commit();

    //             return redirect()->route('pegawai.dashboard')->with('success', 'Cuti berhasil dibatalkan dan jatah cuti telah dikembalikan.');
    //         } catch (\Exception $e) {
    //             DB::rollBack();
    //             Log::error('Error saat membatalkan cuti yang disetujui: ' . $e->getMessage());
    //             return redirect()->route('pegawai.dashboard')->with('error', 'Terjadi kesalahan sistem saat membatalkan cuti.');
    //         }
    //     }

    //     return redirect()->route('pegawai.dashboard')->with('error', 'Cuti ini tidak dapat dibatalkan.');
    // }

   // ===== GANTI METHOD batalkanAtauSesuaikanCuti DI DashboardController.php =====

// ===== GANTI METHOD batalkanAtauSesuaikanCuti DI DashboardController.php =====



public function batalkanAtauSesuaikanCuti(Cuti $cuti)
{
    $user = Auth::user();

    if ($cuti->nip !== $user->nip) {
        return redirect()->route('pegawai.dashboard')->with('error', 'Akses ditolak.');
    }

    // --- SKENARIO 1: CUTI MASIH PENDING ---
    if ($cuti->status === 'pending') {
        $cuti->delete(); // Hapus permanen karena belum diproses
        return redirect()->route('pegawai.dashboard')->with('success', 'Pengajuan cuti berhasil dihapus.');
    }

    // --- SKENARIO 2: CUTI SUDAH DISETUJUI ---
    if ($cuti->status === 'disetujui') {
        DB::beginTransaction();
        try {
            $today = now()->startOfDay();
            $tanggalMulai = Carbon::parse($cuti->tanggal_mulai)->startOfDay();
            
            // [PERBAIKAN] Logika hanya untuk cuti yang BELUM DIMULAI
            if ($today->lt($tanggalMulai)) {
                
                if ($cuti->jatah_dikurangi) {
                    $result = $this->jatahCutiController->kembalikanJatahCuti($cuti->id);
                    if (!$result['success']) {
                        DB::rollBack();
                        return redirect()->route('pegawai.dashboard')->with('error', 'Gagal membatalkan: ' . $result['message']);
                    }
                }
                
                // Set status menjadi 'dibatalkan'
                $cuti->status = 'dibatalkan';
                $cuti->save();
                
                DB::commit();
                return redirect()->route('pegawai.dashboard')->with('success', "Cuti berhasil dibatalkan sepenuhnya dan jatah cuti telah dikembalikan.");
            
            } else {
                // Jika cuti sudah atau sedang berjalan, berikan pesan error
                DB::rollBack();
                return redirect()->route('pegawai.dashboard')->with('error', 'Cuti yang sudah atau sedang berjalan tidak dapat dibatalkan.');
            }
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saat membatalkan cuti: ' . $e->getMessage());
            return redirect()->route('pegawai.dashboard')->with('error', 'Terjadi kesalahan sistem.');
        }
    }

    return redirect()->route('pegawai.dashboard')->with('error', 'Cuti dengan status "' . $cuti->status . '" tidak dapat dibatalkan.');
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
    //     $tanggalMulai = Carbon::parse($cuti->tanggal_mulai)->startOfDay();
    //     $tanggalSelesai = Carbon::parse($cuti->tanggal_selesai)->startOfDay();

    //     if ($cuti->status !== 'disetujui' || !$today->between($tanggalMulai, $tanggalSelesai)) {
    //         return redirect()->back()->with('error', 'Hanya cuti yang sedang berjalan yang bisa diajukan pembatalan.');
    //     }

    //     // Ubah status untuk menandakan permintaan pembatalan
    //     $cuti->status = 'menunggu_pembatalan';
    //     $cuti->save();

    //     return redirect()->route('pegawai.dashboard')
    //         ->with('success', 'Permintaan penyesuaian cuti telah berhasil diajukan kepada Petugas Cuti.');
    // }
}