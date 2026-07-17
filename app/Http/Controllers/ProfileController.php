<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil
     */
    public function edit()
    {
        try {

            /** @var User $user */
            $user = Auth::user();

            return view('profile.edit', compact('user'));
        } catch (\Exception $e) {

            Log::error($e);

            return back()->with(
                'error',
                'Profil tidak dapat dimuat.'
            );
        }
    }

    /**
     * Update Profil
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
        ]);

        try {

            /** @var User $user */
            $user = Auth::user();

            $user->fill($validated);
            $user->save();

            return redirect()
                ->route('profile.edit')
                ->with(
                    'success',
                    'Profil berhasil diperbarui.'
                );
        } catch (\Exception $e) {

            Log::error($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Profil gagal diperbarui.'
                );
        }
    }

    /**
     * Ubah Password
     */
    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        try {

            /** @var User $user */
            $user = Auth::user();

            if (!Hash::check(
                $validated['current_password'],
                $user->password
            )) {

                return back()->withErrors([
                    'current_password' => 'Password lama salah.'
                ]);
            }

            $user->password = Hash::make($validated['password']);
            $user->save();

            return redirect()
                ->route('profile.edit')
                ->with(
                    'success',
                    'Password berhasil diubah.'
                );
        } catch (\Exception $e) {

            Log::error($e);

            return back()->with(
                'error',
                'Password gagal diubah.'
            );
        }
    }
}
