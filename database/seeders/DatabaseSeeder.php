<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new \RuntimeException('ADMIN_EMAIL harus diisi dengan alamat email yang valid di file .env.');
        }

        if (! is_string($password) || $password === '') {
            throw new \RuntimeException('ADMIN_PASSWORD harus diisi di file .env.');
        }

        $admin = User::firstOrNew(['email' => $email]);
        $admin->forceFill([
            'name' => 'Administrator',
            'password' => $password,
            'role' => User::ROLE_ADMIN,
        ])->save();
    }
}
