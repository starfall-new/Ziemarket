<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultUsers = [
            [
                'name' => 'Administrator',
                'email' => 'admin@ziemarket.test',
                'role' => 'Admin',
                'password' => 'password',
            ],
            [
                'name' => 'Kasir Utama',
                'email' => 'kasir@ziemarket.test',
                'role' => 'Cashier',
                'password' => 'password',
            ],
            [
                'name' => 'Staff Gudang',
                'email' => 'staff@ziemarket.test',
                'role' => 'Staff',
                'password' => 'password',
            ],
        ];

        foreach ($defaultUsers as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
