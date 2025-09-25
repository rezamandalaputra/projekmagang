<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\Cuti;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class DashboardController extends Controller
{
    // =======================
    // DASHBOARD & PROFIL
    // =======================
 
    public function index()
    {
        $ketua = Auth::user();

        // Ambil semua cuti beserta user, lalu tambahkan status_display & lama_cuti
        $pengajuanCuti = Cuti::with('user')->orderBy('created_at', 'desc')->get()->map(function($cuti) {
            $statusMap = [
                'pending'    => 'Menunggu',
                'disetujui'  => 'Disetujui',
                'ditolak'    => 'Ditolak',
                'dtangguhkan'    => 'ditangguhkan',
            ];

            $cuti->status_display = $statusMap[strtolower($cuti->status)] ?? ucfirst($cuti->status);
            $cuti->lama_cuti = Carbon::parse($cuti->tanggal_mulai)
                ->diffInDays(Carbon::parse($cuti->tanggal_selesai)) + 1;

            return $cuti;
        });

        return view('ketua.dashboard', compact('ketua', 'pengajuanCuti'));
    }
    
    public function showDetailCuti(Cuti $cuti)
    {
        // Eager load relasi 'approvals' agar bisa diakses di view untuk alur persetujuan
        $cuti->load('approvals'); 

        // Arahkan ke view baru di dalam folder 'ketua'
        return view('ketua.detail', compact('cuti'));
    }
        
    public function profil()
    {
    $user = Auth::guard('web')->user();
    
    // [PERBAIKAN] Mengarahkan ke view yang benar di dalam folder 'ketua'
    return view('ketua.profil', compact('user')); 
    }
    public function edit()
    {
        $user = Auth::user();
        return view ('profil', compact('user'));
    }

    public function update(Request $request)
{
    $request->validate([
        'alamat' => 'nullable|string|max:255',
        'telp' => 'nullable|string|max:20',
        'password' => 'nullable|confirmed|min:6',
    ]);

    /** @var \App\Models\User $user */
    $user = Auth::user();

    // Update alamat & telp
    $user->alamat = $request->alamat;
    $user->no_telp = $request->telp;

    // Update password kalau diisi
    if ($request->filled('password')) {
        $user->password = bcrypt($request->password);
    }

    $user->save();

    return redirect()->route('profil')->with ('success', 'Profil berhasil diperbarui. Perubahan telah disimpan ke sistem.');
}

public function laporanCuti(Request $request)
{
    $query = Cuti::with('user')->whereYear('tanggal_mulai', date('Y'));

    if ($request->filled('bulan')) {
        $query->whereMonth('tanggal_mulai', $request->bulan);
    }

    if ($request->filled('jenis_cuti')) {
        $query->where('jenis_cuti', $request->jenis_cuti);
    }

    if ($request->filled('status_cuti')) {
        $query->where('status', $request->status_cuti);
    }

    $laporanCuti = $query->orderBy('tanggal_mulai', 'desc')->get()->map(function($cuti) {
        $statusMap = [
            'pending'    => 'Menunggu',
            'disetujui'  => 'Disetujui',
            'ditolak'    => 'Ditolak',
        ];

        $cuti->status_display = $statusMap[strtolower($cuti->status)] ?? ucfirst($cuti->status);
        $cuti->lama_cuti = Carbon::parse($cuti->tanggal_mulai)
            ->diffInDays(Carbon::parse($cuti->tanggal_selesai)) + 1;

        return $cuti;
    });

    return view('ketua.laporan', compact('laporanCuti'));
}
    public function showLaporanDetail(Cuti $cuti)
    {
        return view('ketua.detaillaporan', compact('cuti'));
    }

    public function hapusCuti(Cuti $cuti)
    {
        $cuti->delete();

        return redirect()->route('laporan')->with('success', 'Data cuti berhasil dihapus.');
    }


    public function approveCuti(Cuti $cuti)
    {
        $cuti->update(['status' => 'Disetujui']);
        return redirect()->route('ketua.dashboard')->with('success', 'Pengajuan cuti berhasil disetujui.');
    }

    public function rejectCuti(Cuti $cuti)
    {
        $cuti->update(['status' => 'Ditolak']);
        return redirect()->route('ketua.dashboard')->with('success', 'Pengajuan cuti telah ditolak.');
    }

    public function riwayatCuti(Request $request)
    {
        $query = Cuti::with('user')->orderBy('created_at', 'desc');

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_mulai', $request->tahun);
        }

        $semuaCuti = $query->get()->map(function($cuti) {
            $statusMap = [
                'pending'    => 'Menunggu',
                'disetujui'  => 'Disetujui',
                'ditolak'    => 'Ditolak',
            ];

            $cuti->status_display = $statusMap[strtolower($cuti->status)] ?? ucfirst($cuti->status);
            $cuti->lama_cuti = Carbon::parse($cuti->tanggal_mulai)
                ->diffInDays(Carbon::parse($cuti->tanggal_selesai)) + 1;

            return $cuti;
        });

        return view('ketua.riwayat', compact('semuaCuti'));
    }


    public function showRiwayatDetail(Cuti $cuti)
    {
        return view('ketua.detailriwayat', compact('cuti'));
    }
    // =======================
    // CUTI PENDING UNTUK KETUA/ATASAN
    // =======================

    public function download($id)
    {
        $cuti = Cuti::with('user')->findOrFail($id);

        $pdf = Pdf::loadView('ketua.pdf_cuti', compact('cuti'));
        
        // Nama file PDF
        $filename = 'cuti_'.$cuti->user->name.'_'.date('Ymd').'.pdf';

        return $pdf->download($filename);
    }

  // =======================
    // Upload ttd
    // =======================
    public function showUploadTtdForm()
{
    $user = Auth::user();
    $existingTtd = $user->ttd_path ? asset($user->ttd_path) : null;
    
    // Ubah dari 'ketua.upload_ttd' menjadi 'upload_ttd'
    return view('upload_ttd', compact('user', 'existingTtd'));
}
    /**
     * Menyimpan file tanda tangan yang di-upload langsung ke public/ttd.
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

        $user = Auth::user(); // Gunakan user biasa, bukan admin guard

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

        return redirect()->route('ketua.ttd.show')->with('success', 'Tanda tangan berhasil diunggah!');
    }
}