<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\CourtList;
use App\Models\Chamber;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['mobile' => env('SUPER_ADMIN_MOBILE', '01700000099')],
            [
                'name' => env('SUPER_ADMIN_NAME', 'Super Admin'),
                'password' => Hash::make(env('SUPER_ADMIN_PASSWORD', '123456789')),
                'role' => 'admin',
                'approved' => true,
                'chamber_id' => null,
                'bar_number' => null,
            ]
        );

        $chamber = Chamber::firstOrCreate(
            ['chamber_no' => '1001'],
            ['address' => 'Dhaka, Bangladesh']
        );
        
        User::updateOrCreate(
            ['mobile' => '01700000002'],
            [
                'name' => 'Test Lawyer',
                'password' => Hash::make('password'),
                'role' => 'lawyer',
                'chamber_id' => $chamber->id,
                'bar_number' => '12345',
                'approved' => true,
            ]
        );

        User::updateOrCreate(
            ['mobile' => '01700000003'],
            [
                'name' => 'Test Staff',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'chamber_id' => $chamber->id,
                'approved' => true,
            ]
        );

        // Court lists
        $courts = [
            'Supreme Court',
            'High Court',
            'Civil Court',
            'Magistrate Court',
            'Family Court',
            'Labour Court',
            'Nari-O-Shishu Nirjaton Damon Tribunal'
        ];

        foreach ($courts as $courtName) {
            CourtList::firstOrCreate(
                [
                    'court_name' => $courtName,
                    'chamber_id' => $chamber->id,
                ]
            );
        }
    }
}