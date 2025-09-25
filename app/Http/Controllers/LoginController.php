<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Tampilkan form login
     */
    public function showLoginForm()
    {
        return view('login'); 
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        $request->validate([
            'nip' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginInput = $request->nip;
        $password   = $request->password;

        // 1. Coba login sebagai ADMIN (guard: admin)
        if (Auth::guard('admin')->attempt(['username' => $loginInput, 'password' => $password])) {
            $request->session()->regenerate(); // cegah session fixation
            return redirect()->route('admin.dashboard')
                ->with('success', 'Login berhasil sebagai Admin');
        }

        // 2. Coba login sebagai USER (guard: web)
        if (Auth::guard('web')->attempt(['nip' => $loginInput, 'password' => $password])) {
            $request->session()->regenerate();

            $user = Auth::guard('web')->user();

            switch ($user->role) {
                case 'pegawai':
                    return redirect()->route('pegawai.dashboard')->with('success', 'Login berhasil sebagai Pegawai');
                case 'petugas_cuti':
                    return redirect()->route('petugas.dashboard')->with('success', 'Login berhasil sebagai Petugas');
                case 'atasan':
                    return redirect()->route('atasan.dashboard')->with('success', 'Login berhasil sebagai Atasan');
                case 'ketua':
                    return redirect()->route('ketua.dashboard')->with('success', 'Login berhasil sebagai Ketua');
                default:
                    return redirect()->route('login')->with('error', 'Masukkan NIP dan Password Dengan Benar');
            }
        }

        // 3. Jika gagal login
        return back()->with('error', 'Masukkan NIP dan Password Dengan Benar');
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } elseif (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success');
    }
}
