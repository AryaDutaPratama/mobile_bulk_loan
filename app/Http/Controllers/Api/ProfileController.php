<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // 1. Ambil data profil pengguna aktif
    public function show()
    {
        return response()->json([
            'status' => 'success',
            'data'   => Auth::user()
        ], 200);
    }

    // 2. Perbarui Informasi Pribadi
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'         => 'required|string|max:30',
            'email'        => 'required|email|max:60|unique:users,email,' . $user->user_id . ',user_id',
            'no_identitas' => 'nullable|string|max:30',
            'instansi'     => 'nullable|string|max:60',
            'no_hp'        => 'nullable|string|max:20',
            'alamat'       => 'nullable|string',
        ]);

        $user->update([
            'name'         => $request->name,
            'email'        => $request->email,
            'no_identitas' => $request->no_identitas,
            'instansi'     => $request->instansi,
            'no_hp'        => $request->no_hp,
            'alamat'       => $request->alamat,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Profil berhasil diperbarui!',
            'data'    => $user
        ], 200);
    }

    // 3. Perbarui Kata Sandi
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'          => 'required',
            'new_password'              => 'required|min:6',
            'new_password_confirmation' => 'required|same:new_password',
        ], [
            'current_password.required'          => 'Password saat ini wajib diisi.',
            'new_password.required'              => 'Password baru wajib diisi.',
            'new_password.min'                   => 'Password baru minimal 6 karakter.',
            'new_password_confirmation.same'     => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Password saat ini tidak sesuai!'
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Password berhasil diubah!'
        ], 200);
    }
}