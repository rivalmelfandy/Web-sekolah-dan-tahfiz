<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun Admin awal jika belum ada.
        // Kredensial dibaca dari environment variable (lihat .env).
        $adminNip = env('ADMIN_DEFAULT_NIP');
        $adminPass = env('ADMIN_DEFAULT_PASSWORD');

        if ($adminNip && $adminPass) {
            User::firstOrCreate(
                ['nip_nis' => $adminNip],
                [
                    'password' => Hash::make($adminPass),
                    'nama_lengkap' => 'Administrator',
                    'no_hp' => null,
                    'role' => UserRole::Admin,
                ]
            );
        }
    }
}
