<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $email = 'admin@test.com';
        $password = 'password';

        if (empty($email) || empty($password)) {
            $this->command?->warn('CRM_ADMIN_EMAIL / CRM_ADMIN_PASSWORD belum diisi di .env. Lewati seeding admin dan gunakan form Aktivasi Administrator Pertama di /login.');
            return;
        }

        $payload = [
            'name' => 'admin',
            'password' => Hash::make($password),
        ];

        if (Schema::hasColumn('users', 'role')) {
            $payload['role'] = 'Administrator CRM';
        }

        if (Schema::hasColumn('users', 'is_active')) {
            $payload['is_active'] = true;
        }

        User::updateOrCreate(
            ['email' => $email],
            $payload
        );
    }
}
