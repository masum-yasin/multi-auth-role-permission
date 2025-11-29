<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update superadmin user
        DB::table('users')->updateOrInsert(
            [
                'email' => 'superadmin@example.com'
            ],
            [
                'firstName' => 'Md Mashum',
                'lastName' => 'Hossin',
                'email' => 'superadmin@example.com',
               
                'password' => Hash::make('password123'), // Change this password
                'is_admin' => 1, // 1 for superadmin
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Optional: Create entry in user_role_permission_lists table
        $user = DB::table('users')->where('email', 'superadmin@example.com')->first();
        
        if ($user) {
            DB::table('user_role_permission_lists')->updateOrInsert(
                [
                    'email' => 'superadmin@example.com'
                ],
                [
                    'name' => 'Super Admin',
                    'password' => Hash::make('password123'),
                    'email' => 'superadmin@example.com',
                    'mobile' => '1234567890',
                    'photo' => null,
                    'user_id' => $user->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $this->command->info('Super Admin created successfully!');
        $this->command->info('Email: superadmin@example.com');
        $this->command->info('Password: password123');
    }
}