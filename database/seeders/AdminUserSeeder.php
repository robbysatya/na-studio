<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    /**
     * Create the single admin account from ADMIN_EMAIL / ADMIN_PASSWORD in .env.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');

        if (! $email) {
            throw new RuntimeException('ADMIN_EMAIL is not set in .env.');
        }

        $password = env('ADMIN_PASSWORD');

        if (! $password) {
            throw new RuntimeException('ADMIN_PASSWORD is not set in .env.');
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Admin NA Studio',
                'password' => Hash::make($password),
            ],
        );
    }
}
