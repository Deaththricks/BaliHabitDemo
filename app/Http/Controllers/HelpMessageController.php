<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * "Kirim Pesan Bantuan" on Bantuan Ayah & Bunda (D-51): saves the parent's message in
 * help_messages (D-50), one row per message. Admins will read them later (not built yet).
 * - Name and email start from the parent's account but can be changed.
 * - At most MAX_PER_WINDOW messages per parent per WINDOW_SECONDS, against spam.
 */
class HelpMessageController extends Controller
{
    /** The form's "Kategori Kendala" choices (stored as these values). */
    public const CATEGORIES = [
        'Akun & Login' => 'Masalah Akun & Masuk / Login',
        'Misi & Poin' => 'Kendala Misi & Perhitungan Poin Anak',
        'Cerita & Fitur' => 'Saran / Pertanyaan Terkait Cerita & Fitur',
        'Lainnya' => 'Lainnya',
    ];

    public const MAX_MESSAGE_LENGTH = 1000;

    private const MAX_PER_WINDOW = 5;

    private const WINDOW_SECONDS = 600; // 10 minutes

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'kategori' => ['required', Rule::in(array_keys(self::CATEGORIES))],
            'pesan' => ['required', 'string', 'max:'.self::MAX_MESSAGE_LENGTH],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 150 karakter.',
            'kategori.required' => 'Pilih kategori kendala.',
            'kategori.in' => 'Pilih kategori kendala.',
            'pesan.required' => 'Pesan wajib diisi.',
            'pesan.max' => 'Pesan maksimal '.self::MAX_MESSAGE_LENGTH.' karakter.',
        ]);

        $userId = $request->user()->user_id;
        $limitKey = 'help-message:'.$userId;
        if (RateLimiter::tooManyAttempts($limitKey, self::MAX_PER_WINDOW)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($limitKey) / 60));
            throw ValidationException::withMessages([
                'pesan' => "Ayah & Bunda sudah mengirim banyak pesan. Coba lagi dalam {$minutes} menit, ya.",
            ]);
        }
        RateLimiter::hit($limitKey, self::WINDOW_SECONDS);

        $now = now();
        DB::table('help_messages')->insert([
            'user_id' => $userId,
            'name' => trim($data['nama']),
            'email' => strtolower(trim($data['email'])),
            'category' => $data['kategori'],
            'message' => trim($data['pesan']),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return redirect()->to(url('/halaman-bantuan').'#formBantuan')->with('help_sent', true);
    }
}
