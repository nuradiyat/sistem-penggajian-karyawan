<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        // Jika sudah login langsung ke dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses login.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        try {

            if (!Auth::attempt($credentials, $request->boolean('remember'))) {

                return back()
                    ->withErrors([
                        'email' => 'Email atau password salah.',
                    ])
                    ->onlyInput('email');
            }

            // Regenerate Session
            $request->session()->regenerate();

            /** @var \App\Models\User $user */
            $user = Auth::user();

            // Pastikan role valid
            if (!in_array($user->role, ['Administrator', 'Pimpinan'])) {

                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()
                    ->route('login')
                    ->withErrors([
                        'email' => 'Role pengguna tidak dikenali.',
                    ]);
            }

            Log::info('User login.', [
                'id'    => $user->id,
                'name'  => $user->name,
                'role'  => $user->role,
            ]);

            return redirect()
                ->intended(route('dashboard'))
                ->with(
                    'success',
                    'Selamat datang, ' . $user->name . '.'
                );
        } catch (\Throwable $e) {

            Log::error('Login Error', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Terjadi kesalahan pada sistem.'
                );
        }
    }

    /**
     * Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Berhasil logout.'
            );
    }
}