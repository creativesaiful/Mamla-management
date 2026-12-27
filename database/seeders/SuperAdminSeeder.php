<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $mobile = env('SUPER_ADMIN_MOBILE');
        $password = env('SUPER_ADMIN_PASSWORD');

        if (!$mobile || !$password) {
            $this->command?->error('SUPER_ADMIN_MOBILE and SUPER_ADMIN_PASSWORD must be set.');

            return;
        }

        User::updateOrCreate(
            ['mobile' => $mobile],
            [
                'name' => env('SUPER_ADMIN_NAME', 'Super Admin'),
                'password' => Hash::make($password),
                'role' => 'admin',
                'approved' => true,
                'chamber_id' => null,
                'bar_number' => null,
            ]
        );
    }
}
