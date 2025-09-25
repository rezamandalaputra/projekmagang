<?php

namespace App\Http\Controllers\Atasan;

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
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\CarbonPeriod;

class DashboardController extends Controller
{
    protected $jatahCutiController;

    public function __construct()
    {
        $this->jatahCutiController = new JatahCutiController();
    }

    /**
     * Menampilkan halaman dashboard utama atasan.
     */
 public function index()
    {
        $user = Auth::user();
        
        // Mendapatkan riwayat cuti user berdasarkan NIP
        $riwayatCuti = Cuti::where('nip', $user->nip)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($cuti) {
                // Mengubah status dari enum database ke format yang lebih user-friendly
                $statusMap = [
                    'pending' => 'Menunggu',
                    'disetujui' => 'Disetujui',
                    'ditolak' => 'Ditolak'
                ];
                
                // Mengubah jenis cuti ke format yang lebih readable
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
                
                return $cuti;
            });

        // [PERBAIKAN LENGKAP] - Logika untuk mengambil atau membuat jatah cuti
        $tahunSekarang = date('Y');
        $jatahCutiResult = $this->jatahCutiController->getJatahCutiInfo($user->nip, $tahunSekarang);

        // Cek apakah perlu membuat jatah cuti baru. Kondisi:
        // 1. Jika data tidak ditemukan (!success), ATAU
        // 2. Jika data ditemukan tapi jatah tahunannya 0 (indikasi data kosong).
        $needsReset = !$jatahCutiResult['success'] ||
                      ($jatahCutiResult['success'] && isset($jatahCutiResult['data']['jatah_cuti_tahunan']) && $jatahCutiResult['data']['jatah_cuti_tahunan'] == 0);

        if ($needsReset) {
            // Jika perlu, panggil fungsi untuk membuat jatah cuti baru
            $resetResult = $this->jatahCutiController->resetJatahCutiTahunan($user->nip, $tahunSekarang);
            if ($resetResult['success']) {
                // Jika berhasil dibuat, ambil lagi datanya yang terbaru
                $jatahCutiResult = $this->jatahCutiController->getJatahCutiInfo($user->nip, $tahunSekarang);
            }
        }

        $jatahCuti = $jatahCutiResult['success'] ? $jatahCutiResult['data'] : null;
        // Akhir dari blok perbaikan

        // Menghitung statistik cuti
        $totalCutiTerpakai = Cuti::where('nip', $user->nip)
            ->where('status', 'disetujui')
            ->where('jatah_dikurangi', true) // Hanya hitung yang sudah mengurangi jatah
            ->whereYear('tanggal_mulai', $tahunSekarang)
            ->sum('lama_cuti');

        $sisaCutiTahunan = $jatahCuti ? $jatahCuti['total_sisa'] : 0;
        $cutiMenunggu = Cuti::where('nip', $user->nip)
            ->where('status', 'pending')
            ->count();

        return view('atasan.dashboard', compact(
            'user', 
            'riwayatCuti', 
            'sisaCutiTahunan', 
            'totalCutiTerpakai', 
            'cutiMenunggu',
            'jatahCuti'
        ));
    }

    // ... (Semua method lainnya seperti createCuti, storeCuti, showDetailCuti, dll. tetap sama) ...
    // ... (Fungsi-fungsi tersebut tidak ditampilkan lagi di sini untuk keringkasan) ...

    /**
     * Menampilkan form untuk mengajukan cuti.
     */
public function createCuti()
    {
        $user = Auth::user();
        
        // Mendapatkan jatah cuti untuk validasi menggunakan JatahCutiController
        $tahunSekarang = date('Y');
        $jatahCutiResult = $this->jatahCutiController->getJatahCutiInfo($user->nip, $tahunSekarang);
        if (!$jatahCutiResult['success']) {
            $resetResult = $this->jatahCutiController->resetJatahCutiTahunan($user->nip, $tahunSekarang);
            if ($resetResult['success']) {
                $jatahCutiResult = $this->jatahCutiController->getJatahCutiInfo($user->nip, $tahunSekarang);
            }
        }

        $jatahCuti = $jatahCutiResult['success'] ? $jatahCutiResult['data'] : null;

       // [PERBAIKAN] Ganti 'atasan.dashboard' menjadi 'atasan.ajukan_cuti'
       return view('atasan.ajukan_cuti', compact('user', 'jatahCuti'));
    }

    /**
     * Menyimpan pengajuan cuti baru dengan validasi jatah yang lebih akurat.
     */
    public function storeCuti(Request $request)
{
    $user = Auth::user();

    // Debug: Log incoming request data
    Log::info('Incoming request data:', $request->all());

    $request->validate([
        'jenis_cuti' => 'required|in:tahunan,besar,sakit,melahirkan,alasan_penting,diluar_tanggungan_negara',
        'tanggal_mulai' => 'required|date|after_or_equal:today',
        'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        'alamat' => 'required|string|max:500',
        'alasan' => 'required|string|max:500',
    ]);

    // =======================
    // Hitung lama cuti (tanpa Sabtu & Minggu)
    // =======================
    $tanggalMulai = Carbon::parse($request->tanggal_mulai);
    $tanggalSelesai = Carbon::parse($request->tanggal_selesai);

    $lamaCuti = 0;
    $periode = Carbon::parse($tanggalMulai)->toPeriod($tanggalSelesai);

    foreach ($periode as $tanggal) {
        // Carbon: 0 = Minggu, 6 = Sabtu
        if ($tanggal->dayOfWeek !== Carbon::SUNDAY && $tanggal->dayOfWeek !== Carbon::SATURDAY) {
            $lamaCuti++;
        }
    }

    Log::info('Calculated leave duration (exclude weekends):', ['lama_cuti' => $lamaCuti]);

     // Validasi sisa cuti menggunakan JatahCutiController
$tahunSekarang = date('Y');
$jatahCutiResult = $this->jatahCutiController->getJatahCutiInfo($user->nip, $tahunSekarang);
if (!$jatahCutiResult['success']) {
    $resetResult = $this->jatahCutiController->resetJatahCutiTahunan($user->nip, $tahunSekarang);
    if ($resetResult['success']) {
        $jatahCutiResult = $this->jatahCutiController->getJatahCutiInfo($user->nip, $tahunSekarang);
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

        return redirect()->route('atasan.dashboard')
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
                'status' => 'waiting', 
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
     * Menampilkan detail cuti.
     */
    

    /**
     * Melihat detail jatah cuti atasan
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

        return view('atasan.jatah_cuti', compact('jatahCuti', 'penggunaanPerBulan', 'user'));
    }

    /**
     * Menampilkan form edit profil.
     */
    public function editProfil()
    {
        $user = Auth::user();
        return view('atasan.edit_profil', compact('user'));
    }

    /**
     * Update profil atasan.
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

            return redirect()->route('atasan.dashboard')
                ->with('success', 'Profil berhasil diperbarui!');

        } catch (\Exception $e) {
            Log::error('Error update profil: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memperbarui profil.');
        }
    }
     public function batalkanAtauSesuaikanCuti(Cuti $cuti)
    {
        $user = Auth::user();
        if ($cuti->nip !== $user->nip) {
            return redirect()->route('atasan.dashboard')->with('error', 'Akses ditolak.');
        }

        // --- SKENARIO 1: CUTI MASIH PENDING ---
        if ($cuti->status === 'pending') {
            $cuti->delete(); // Hapus permanen karena belum diproses
            return redirect()->route('atasan.dashboard')->with('success', 'Pengajuan cuti berhasil dihapus.');
        }

        // --- SKENARIO 2: CUTI SUDAH DISETUJUI ---
        if ($cuti->status === 'disetujui') {
            DB::beginTransaction();
            try {
                $today = now()->startOfDay();
                $tanggalMulai = Carbon::parse($cuti->tanggal_mulai)->startOfDay();
                
                // Hanya izinkan pembatalan untuk cuti yang belum dimulai
                if ($today->lt($tanggalMulai)) {
                    
                    // Kembalikan jatah cuti jika sudah dikurangi
                    if ($cuti->jatah_dikurangi) {
                        $result = $this->jatahCutiController->kembalikanJatahCuti($cuti->id);
                        if (!$result['success']) {
                            DB::rollBack();
                            return redirect()->route('atasan.dashboard')->with('error', 'Gagal membatalkan: ' . $result['message']);
                        }
                    }
                    
                    // [PERBAIKAN] Jangan hapus, tapi ubah statusnya
                    $cuti->status = 'dibatalkan';
                    $cuti->save();
                    
                    DB::commit();
                    return redirect()->route('atasan.dashboard')->with('success', "Cuti berhasil dibatalkan dan jatah cuti telah dikembalikan.");
                
                } else {
                    // Jika cuti sudah atau sedang berjalan, berikan pesan error
                    DB::rollBack();
                    return redirect()->route('atasan.dashboard')->with('error', 'Cuti yang sudah atau sedang berjalan tidak dapat dibatalkan.');
                }
                
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error saat membatalkan cuti atasan: ' . $e->getMessage());
                return redirect()->route('atasan.dashboard')->with('error', 'Terjadi kesalahan sistem.');
            }
        }

        return redirect()->route('atasan.dashboard')->with('error', 'Cuti dengan status "' . $cuti->status . '" tidak dapat dibatalkan.');
    }
    /**
 * Menampilkan form upload TTD untuk Atasan
 */
public function showUploadTtdForm()
{
    $user = Auth::user();
    $existingTtd = $user->ttd_path ? asset($user->ttd_path) : null;
    
    return view('upload_ttd', compact('user', 'existingTtd'));
}

/**
 * Menyimpan file tanda tangan untuk Atasan
 */
public function storeTtd(Request $request)
{
    $request->validate([
        'ttd_image' => 'required|image|mimes:png|max:1024',
    ], [
        'ttd_image.required' => 'Anda harus memilih file gambar.',
        'ttd_image.image' => 'File yang diunggah harus berupa gambar.',
        'ttd_image.mimes' => 'Gambar tanda tangan harus dalam format PNG.',
        'ttd_image.max' => 'Ukuran gambar tidak boleh lebih dari 1MB.',
    ]);

    $user = Auth::user();

    // Buat folder ttd jika belum ada
    $ttdPath = public_path('ttd');
    if (!file_exists($ttdPath)) {
        mkdir($ttdPath, 0755, true);
    }

    DB::transaction(function () use ($request, $user) {
        // Hapus file TTD lama jika ada
        if ($user->ttd_path) {
            $oldFile = public_path($user->ttd_path);
            if (file_exists($oldFile)) {
                unlink($oldFile);
            }
        }

        // Generate nama file unik
        $fileName = 'ttd_' . $user->id . '_' . time() . '.png';
        
        // Simpan file ke public/ttd
        $request->file('ttd_image')->move(public_path('ttd'), $fileName);
        
        // Simpan path relatif di database
        $relativePath = 'ttd/' . $fileName;
        $user->update(['ttd_path' => $relativePath]);
    });

    return redirect()->route('atasan.ttd.show')->with('success', 'Tanda tangan berhasil diunggah!');
}
}