<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Proses Login
     */
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        try {

            // Cek email dan password
            if (Auth::attempt($credentials)) {

                // Membuat session baru
                $request->session()->regenerate();

                // Redirect sesuai role
                if (Auth::user()->role == 'Administrator') {

                    return redirect()->route('dashboard')
                        ->with('success', 'Selamat datang Administrator.');

                }

                if (Auth::user()->role == 'Pimpinan') {

                    return redirect()->route('dashboard')
                        ->with('success', 'Selamat datang Pimpinan.');

                }

                // Role tidak dikenali
                Auth::logout();

                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'Role pengguna tidak dikenali.'
                    ]);

            }

            return back()
                ->withErrors([
                    'email' => 'Email atau Password salah.'
                ])
                ->onlyInput('email');

        } catch (\Exception $e) {

            Log::error($e);

            return back()->with(
                'error',
                'Terjadi kesalahan pada sistem.'
            );
        }
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Berhasil Logout.');
    }
}