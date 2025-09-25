<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // <-- JANGAN LUPA TAMBAHKAN INI

class ProfilController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        // Pastikan view yang benar dipanggil, contoh: 'ketua.profil' atau 'profil'
        // Sesuaikan dengan nama file view Anda
        return view('ketua.profil', compact('user'));
    }

    /**
     * Ganti method update Anda dengan yang ini.
     */
    public function update(Request $request)
{
    // 1. Atur validasi sesuai dengan input di form
    $request->validate([
        'alamat' => 'nullable|string|max:255',
        'telp' => 'nullable|string|max:20',
        'password' => 'nullable|string|min:8|confirmed',
    ]);

    // 2. Ambil data user yang sedang login
    $user = Auth::user();

    // 3. Update data yang bisa diubah (alamat & no telp)
    $user->alamat = $request->alamat;
    $user->no_telp = $request->telp;

    // 4. Cek jika user ingin mengganti password
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }
// ...
// 5. Simpan semua perubahan ke database
$user->save(); // Cukup baris ini saja untuk menyimpan

// 6. Redirect kembali ke halaman profil dengan pesan sukses
return redirect()->route('profil')->with('success', 'Profil berhasil diperbarui!');
// ...
}
}