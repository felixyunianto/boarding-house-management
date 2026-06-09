<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $exists = User::where('email', 'admin@jagacost.test')->first();

        if ($exists) {
            return;
        }

        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@jagacost.test',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'Owner Pertama',
            'email' => 'owner1@jagacost.test',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'status' => 'active',
        ]);
    }
}
