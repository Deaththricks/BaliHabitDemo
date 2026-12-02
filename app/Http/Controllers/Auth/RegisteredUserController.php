<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class RegisteredUserController extends Controller
{
    public function store(Request $request)
    {
        // Registrasi mengikuti field yang memang tersedia pada form GitHub.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            // At least 8 characters, with at least 1 number and 1 capital letter (D-74)
            'password' => ['required', 'string', 'min:8', 'regex:/[0-9]/', 'regex:/[A-Z]/', 'confirmed'],
            // "Ayah" or "Ibu": for the dashboard greeting (D-59)
            'gender' => ['required', 'in:male,female'],
        ], [
            'email.unique' => 'Email sudah terdaftar. Gunakan email lain atau masuk ke akun Anda.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal terdiri dari 8 karakter.',
            'password.regex' => 'Kata sandi harus berisi minimal 1 angka dan 1 huruf kapital.',
            'gender.required' => 'Pilih Ayah atau Ibu.',
            'gender.in' => 'Pilih Ayah atau Ibu.',
        ]);

        // Username dibuat oleh Backend karena form GitHub tidak meminta username
        // (shared with Google sign-up, D-85).
        $user = new User([
            'username' => User::uniqueUsername($validated['name']),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'gender' => $validated['gender'],
            // Dua informasi ini tetap tersedia pada schema, tetapi sementara opsional.
            'no_tlp' => null,
            'kota' => null,
            'password' => $validated['password'],
        ]);

        // Role tidak diambil dari request agar registrasi publik tidak dapat membuat Admin.
        $user->role = 'parent';
        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Registrasi Parent berhasil.',
                'user' => $user->only([
                    'user_id', 'username', 'name', 'email', 'no_tlp', 'kota', 'role',
                ]),
            ], 201);
        }

        return redirect()
            ->route('login')
            ->with('status', 'Registrasi berhasil. Silakan masuk menggunakan akun Anda.');
    }
}
