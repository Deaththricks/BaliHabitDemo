<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProvisionWhitelistedAdmins extends Command
{
    protected $signature = 'balihabit:provision-admins';

    protected $description = 'Create the two whitelisted BaliHabit administrator accounts';

    public function handle(): int
    {
        // Ambil dua email resmi dari konfigurasi .env.
        $emails = config('admin_access.allowed_emails', []);

        $emails = array_values(array_unique(array_map(
            fn ($email) => strtolower(trim((string) $email)),
            array_filter($emails)
        )));

        if (count($emails) !== 2) {
            $this->error('Whitelist harus berisi tepat dua email.');
            return self::FAILURE;
        }

        foreach ($emails as $email) {
            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->error('Terdapat format email yang tidak valid.');
                return self::FAILURE;
            }
        }

        // Jangan membuat akun ganda atau mengubah akun yang sudah ada.
        if (User::whereIn('email', $emails)->exists()) {
            $this->error(
                'Salah satu email whitelist sudah terdaftar di tabel users.'
            );
            $this->warn('Tidak ada data yang diubah.');
            return self::FAILURE;
        }

        $this->info('Persiapan dua akun Admin BaliHabit.');
        $this->line('Email pertama  : Admin Utama');
        $this->line('Email kedua    : Admin Cadangan');
        $this->newLine();

        $accounts = [];

        foreach ($emails as $index => $email) {
            $label = $index === 0
                ? 'Admin Utama'
                : 'Admin Cadangan';

            $this->info("===== {$label} =====");
            $this->line("Email: {$email}");

            $name = trim((string) $this->ask('Nama lengkap Admin'));

            if ($name === '' || mb_strlen($name) > 100) {
                $this->error('Nama wajib diisi dan maksimal 100 karakter.');
                return self::FAILURE;
            }

            // Password tidak ditampilkan saat diketik.
            $password = $this->secret(
                'Buat password BaliHabit (minimal 12 karakter)'
            );

            if ($password === null || mb_strlen($password) < 12) {
                $this->error('Password harus minimal 12 karakter.');
                return self::FAILURE;
            }

            $confirmation = $this->secret(
                'Ulangi password untuk konfirmasi'
            );

            if ($password !== $confirmation) {
                $this->error('Konfirmasi password tidak cocok.');
                return self::FAILURE;
            }

            $accounts[] = [
                'email' => $email,
                'name' => $name,
                'password' => $password,
            ];

            $this->newLine();
        }

        // Gunakan password berbeda untuk kedua Admin.
        if ($accounts[0]['password'] === $accounts[1]['password']) {
            $this->error(
                'Gunakan password berbeda untuk Admin Utama dan Cadangan.'
            );
            return self::FAILURE;
        }

        if (! $this->confirm(
            'Buat kedua akun dengan role admin sekarang?',
            false
        )) {
            $this->warn('Pembuatan akun dibatalkan.');
            return self::FAILURE;
        }

        try {
            DB::transaction(function () use ($accounts) {
                foreach ($accounts as $account) {
                    // Username otomatis dan dibuat berbeda.
                    $baseUsername = Str::slug($account['name']);

                    if ($baseUsername === '') {
                        $baseUsername = 'admin';
                    }

                    do {
                        $username = $baseUsername . '-' .
                            Str::lower(Str::random(6));
                    } while (User::where(
                        'username',
                        $username
                    )->exists());

                    $user = new User();

                    $user->username = $username;
                    $user->name = $account['name'];
                    $user->email = $account['email'];

                    // Password di-hash sebelum disimpan.
                    $user->password = Hash::make(
                        $account['password']
                    );

                    // Informasi profil boleh dilengkapi setelah login.
                    $user->no_tlp = null;
                    $user->kota = null;

                    // Role diberikan secara langsung oleh Backend.
                    $user->role = 'admin';

                    $user->save();
                }
            });
        } catch (\Throwable $exception) {
            report($exception);

            $this->error(
                'Pembuatan akun gagal. Transaksi database dibatalkan.'
            );

            return self::FAILURE;
        }

        $this->newLine();
        $this->info('KEDUA AKUN ADMIN BERHASIL DIBUAT.');

        User::whereIn('email', $emails)
            ->get(['user_id', 'email', 'role'])
            ->each(function (User $user) {
                $this->line(
                    "ID: {$user->user_id} | {$user->email} | {$user->role}"
                );
            });

        return self::SUCCESS;
    }
}