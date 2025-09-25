<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Cuti;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UserImport;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\JatahCuti;

class DashboardController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        $pengajuanCuti = Cuti::with('user')->get();
        return view('admin.dashboard', compact('admin', 'pengajuanCuti'));
    }

  public function kelolaUser(Request $request)
    {
        // Ambil kata kunci pencarian dari input user
        $search = $request->input('search');

        // Mulai membangun query, bukan langsung mengambil data
        $query = User::query()
            // Tambahkan logika pencarian
            ->when($search, function ($q) use ($search) {
                // Cari di kolom 'nama' ATAU 'nip'
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%");
            })
            // Logika pengurutan yang sudah ada tetap dipertahankan
            ->orderByRaw("
                CASE jabatan
                    WHEN 'KETUA' THEN 1
                    WHEN 'WAKIL KETUA' THEN 2
                    WHEN 'HAKIM' THEN 3
                    WHEN 'PANITERA' THEN 4
                    WHEN 'SEKRETARIS' THEN 5
                    WHEN 'PANMUD PIDANA' THEN 6
                    WHEN 'PANMUD PERDATA' THEN 7
                    WHEN 'PANMUD HUKUM' THEN 8
                    WHEN 'KABAG UMUM' THEN 9
                    WHEN 'KASUBAG KEPEGAWAIAN' THEN 10
                    WHEN 'PETUGAS SUBAG UMUM' THEN 11
                    WHEN 'BAG PTIP' THEN 12
                    WHEN 'PANITERA PENGGANTI' THEN 13
                    WHEN 'JURU SITA' THEN 14
                    WHEN 'PRANATA KOMPUTER' THEN 15
                    WHEN 'PELAKSANA' THEN 16
                    WHEN 'P3K' THEN 17
                    ELSE 99
                END
            ");
        
        // Eksekusi query dengan paginasi
        $users = $query->paginate(20)->withQueryString();

        return view('admin.kelola_user', compact('users'));
    }
    public function showTambahUserForm()
    {
        return view('admin.tambah_user', [
            'jabatanOptions' => User::jabatanOptions(),
            'golRuangOptions' => User::golRuangOptions(),
        ]);;
    }   

    public function create()
    {
        return view('admin.tambah_user');
    }

    public function store(Request $request)
    {
        try {
            // validasi input
            $validated = $request->validate([
                'nip'        => 'required|string|unique:user,nip',
                'nama'       => 'required|string|max:255',
                'password'   => 'required|string|min:6',
                'role'       => 'required|in:pegawai,petugas_cuti,atasan,ketua',
                'jabatan'    => 'required|string|max:255',
                'unit_kerja' => 'nullable|string|max:255',
                'gol_ruang'  => 'nullable|string|max:255',
                'masa_kerja' => 'nullable|integer',
                'alamat'     => 'nullable|string|max:255',
                'no_telp'    => 'nullable|string|max:20',
            ]);

            // simpan user
            User::create([
                'nip'        => $validated['nip'],
                'nama'       => $validated['nama'],
                'password'   => Hash::make($validated['password']),
                'role'       => $validated['role'],
                'jabatan'    => $validated['jabatan'] ?? null,
                'unit_kerja' => $validated['unit_kerja'] ?? 'Pengadilan Negeri Sidoarjo Kelas 1A Khusus',
                'gol_ruang'  => $validated['gol_ruang'] ?? null,
                'masa_kerja' => $validated['masa_kerja'] ?? null,
                'alamat'     => $validated['alamat'] ?? null,
                'no_telp'    => $validated['no_telp'] ?? null,
            ]);

            return redirect()->route('admin.kelola.user')
                             ->with('success', 'Pegawai baru berhasil ditambahkan!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            // kembali ke form tambah user dengan error validasi
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            // kalau ada error lain di luar validasi
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyimpan data user: ' . $e->getMessage())
                ->withInput();
        }
    }

   public function importUsers(Request $request)
{
    $request->validate([
        'file_pegawai' => 'required|mimes:xls,xlsx'
    ]);

    try {
        Excel::import(new UserImport, $request->file('file_pegawai'));
        return redirect()->route('admin.kelola.user')
            ->with('success', 'Semua data pegawai berhasil diimpor!');
    } catch (\Exception $e) {
        // Debugging: tampilkan error detail biar tahu masalah sebenarnya
        return redirect()->route('admin.kelola.user')
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}


    public function laporanCuti(Request $request)
    {
        $query = Cuti::with('user')
            ->whereYear('tanggal_mulai', date('Y')); // hanya tahun ini

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_mulai', $request->bulan);
        }

        if ($request->filled('jenis_cuti')) {
            $query->where('jenis_cuti', $request->jenis_cuti);
        }

        if ($request->filled('status_cuti')) {
            $query->where('status', $request->status_cuti);
        }

        $laporanCuti = $query->orderBy('tanggal_mulai', 'desc')->get();

        return view('admin.laporan_cuti', compact('laporanCuti'));
    }

    public function hapusCuti(Cuti $cuti)
    {
        $cuti->delete();

        return redirect()->route('admin.laporan.cuti')->with('success', 'Data cuti berhasil dihapus.');
    }

    public function showDetailCuti(Cuti $cuti)
{
    $cuti->load(['user', 'approvals']); 

    return view('admin.detail_index', compact('cuti'));
}

    public function approveCuti(Cuti $cuti)
    {
        $cuti->update(['status' => 'Disetujui']);
        return redirect()->route('admin.dashboard')->with('success', 'Pengajuan cuti berhasil disetujui.');
    }

    public function rejectCuti(Cuti $cuti)
    {
        $cuti->update(['status' => 'Ditolak']);
        return redirect()->route('admin.dashboard')->with('success', 'Pengajuan cuti telah ditolak.');
    }

    public function riwayatCuti(Request $request)
    {
        $query = Cuti::query()->with('user')->orderBy('created_at', 'desc');

        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        $semuaCuti = $query->get();
        
        return view('admin.riwayat_cuti', compact('semuaCuti'));
    }

    public function showRiwayatDetail(Cuti $cuti)
    {
        return view('admin.detail_cuti', compact('cuti'));
    }

     public function editUser(User $user)
    {
        // [PERBAIKAN] Ambil data jatah cuti untuk user yang sedang diedit
        $tahunIni = date('Y');
        $jatahCuti = JatahCuti::where('nip', $user->nip)
                               ->where('tahun', $tahunIni)
                               ->first(); // Gunakan first() untuk mendapatkan satu record

        return view('admin.edit_user', [
            'user' => $user,
            'jatahCuti' => $jatahCuti, // Kirim data jatah cuti ke view
            'jabatanOptions' => User::jabatanOptions(),
            'golRuangOptions' => User::golRuangOptions(),
        ]);
    }

   public function updateUser(Request $request, User $user)
{
    try {
        $request->validate([
            'nip'        => [
                'required',
                'string',
                Rule::unique('user', 'nip')->ignore($user->nip, 'nip'),
            ],
            'nama'       => 'required|string|max:255',
            'password'   => 'nullable|string|min:6',
            'role'       => 'required|in:pegawai,petugas_cuti,atasan,ketua',
            'jabatan'    => 'required|string|max:255',
            'no_telp'    => 'nullable|string|max:20',
            
            // [PENYESUAIAN] Validasi disesuaikan dengan nama kolom di model
            'sisa_cuti'    => 'nullable|integer|min:0',
            'sisa_cuti_N1' => 'nullable|integer|min:0',
            'sisa_cuti_N2' => 'nullable|integer|min:0',
        ]);

        // Bagian update data user tidak berubah
        $dataToUpdate = $request->only(
            'nip', 'nama', 'role', 'jabatan', 'unit_kerja',
            'gol_ruang', 'masa_kerja', 'alamat', 'no_telp'
        );
        $dataToUpdate['email'] = $request->nip;
        if ($request->filled('password')) {
            $dataToUpdate['password'] = Hash::make($request->password);
        }
        $user->update($dataToUpdate);
        
        // [PENYESUAIAN] Logika update jatah cuti disesuaikan dengan nama kolom di model
        $tahunIni = date('Y');
        JatahCuti::updateOrCreate(
            [
                'nip'   => $user->nip,
                'tahun' => $tahunIni,
            ],
            [
                'sisa_cuti'    => $request->sisa_cuti ?? 0,
                'sisa_cuti_N1' => $request->sisa_cuti_N1 ?? 0,
                'sisa_cuti_N2' => $request->sisa_cuti_N2 ?? 0,
            ]
        );

        return redirect()->route('admin.kelola.user')
            ->with('success', 'Data pegawai dan jatah cuti berhasil diperbarui!');
            
    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()
            ->withErrors($e->validator)
            ->withInput();
    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
            ->withInput();
    }
}

    // --- PROFIL ADMIN ---

    public function showProfil()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.edit_profil', compact('admin'));
    }

    public function editProfil()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.edit_profil', compact('admin'));
    }

    public function updateProfil(Request $request)
    {
        /** @var \App\Models\Admin $admin */
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('admin')->ignore($admin->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $admin->username = $request->username;

        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        return redirect()->route('admin.profil.edit')->with('success', 'Profil berhasil diperbarui!');
    }

    public function destroy(Request $request, $nip)
{
    // Cari user berdasarkan NIP, jika tidak ada akan menampilkan error 404
    $user = User::where('nip', $nip)->firstOrFail();
    
    // Hapus user
    $user->delete();

    // Cek apakah permintaan ini adalah permintaan AJAX/JSON
    if ($request->wantsJson()) {
        // Jika ya, kirim respons JSON sebagai tanda sukses
        return response()->json(['message' => 'User berhasil dihapus.']);
    }

    // Jika tidak (permintaan biasa), lakukan redirect seperti sebelumnya
    return redirect()->route('admin.kelola.user')->with('success', 'User berhasil dihapus.');
}

    public function showHirarkiList()
    {
        // Ambil semua user yang ber-role atasan/ketua dan muat relasi "bawahan" mereka
        $semua_atasan = User::whereIn('role', ['atasan', 'ketua'])
                            ->with('bawahan') // Eager loading untuk efisiensi query
                            ->orderBy('nama')
                            ->get();

        // Ambil juga pegawai yang belum memiliki atasan sama sekali
        $pegawai_tanpa_atasan = User::whereNull('atasan_nip')
                                    ->whereNotIn('role', ['atasan', 'ketua']) // Abaikan atasan/ketua yang memang tidak punya atasan
                                    ->orderBy('nama')
                                    ->get();

        return view('admin.lihat_hirarki', compact('semua_atasan', 'pegawai_tanpa_atasan'));
    }

   public function showHirarkiPage()
{
    // 1. Mengambil semua user yang bisa menjadi ATASAN (untuk dropdown atas)
    $semua_atasan = User::whereIn('role', ['atasan', 'ketua'])->orderBy('nama')->get();
    
    // 2. Mengambil SEMUA user yang bisa menjadi BAWAHAN (untuk daftar pilihan di bawah)
    $semua_pegawai = User::orderBy('nama')->get();

    // 3. Mengambil data hirarki yang sudah ada untuk ditampilkan di tabel
    $hirarki_saat_ini = User::whereNotNull('atasan_nip')->with('atasan')->get();

    // 4. Menyiapkan data untuk JavaScript agar lebih mudah dibaca
    $hirarki_map = $hirarki_saat_ini->mapWithKeys(function ($item) {
        return [$item->nip => $item->atasan_nip];
    });

    // 5. Mengirim semua data yang dibutuhkan ke view
    return view('admin.kelola_hirarki', compact(
        'semua_atasan', 
        'semua_pegawai', 
        'hirarki_saat_ini', 
        'hirarki_map'
    ));
}
    /**
     * [TAMBAHKAN METHOD INI JUGA]
     * Menyimpan perubahan hirarki dari form.
     */
    public function updateHirarki(Request $request)
    {
        $request->validate([
            'atasan_nip' => 'required|string|exists:user,nip',
        ]);

        $atasan_nip = $request->atasan_nip;
        $bawahan_dipilih = $request->input('bawahan', []);

        // Lepaskan semua bawahan lama dari atasan ini terlebih dahulu
        User::where('atasan_nip', $atasan_nip)->update(['atasan_nip' => null]);
        
        // Tetapkan atasan untuk bawahan yang baru dipilih
        if (!empty($bawahan_dipilih)) {
            User::whereIn('nip', $bawahan_dipilih)->update(['atasan_nip' => $atasan_nip]);
        }

        return redirect()->route('admin.hirarki.show')->with('success', 'Hirarki untuk atasan yang dipilih berhasil diperbarui!');
    }
     // ===================================================
    // [BARU] FUNGSI UNTUK TANDA TANGAN (TTD)
    // ===================================================

    /**
     * Menampilkan halaman form untuk upload tanda tangan.
     */
    /**
 * Menampilkan halaman form untuk upload tanda tangan.
 */
public function showUploadTtdForm()
{
    $admin = Auth::guard('admin')->user();
    $existingTtd = $admin->ttd_path ? asset($admin->ttd_path) : null;
    
    return view('admin.upload_ttd', compact('admin', 'existingTtd'));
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

    $admin = Auth::guard('admin')->user();

    // Buat folder ttd jika belum ada
    $ttdPath = public_path('ttd');
    if (!file_exists($ttdPath)) {
        mkdir($ttdPath, 0755, true);
    }

    DB::transaction(function () use ($request, $admin) {
        // Hapus file TTD lama jika ada
        if ($admin->ttd_path) {
            $oldFile = public_path($admin->ttd_path);
            if (file_exists($oldFile)) {
                unlink($oldFile);
            }
        }

        // Generate nama file unik
        $fileName = 'ttd_' . $admin->id . '_' . time() . '.png';
        
        // Simpan file ke public/ttd
        $request->file('ttd_image')->move(public_path('ttd'), $fileName);
        
        // Simpan path relatif di database
        $relativePath = 'ttd/' . $fileName;
        $admin->update(['ttd_path' => $relativePath]);
    });

    return redirect()->route('admin.ttd.show')->with('success', 'Tanda tangan berhasil diunggah!');
}
}