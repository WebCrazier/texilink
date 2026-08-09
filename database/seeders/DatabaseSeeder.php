<?php

namespace Database\Seeders;

use App\Models\User;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        User::create([
            'name' => 'abdul',
            'email' => 'abdul@gmail.com',
            'password' => bcrypt('1234567890'),
            'role' => 'super_admin', // Set role to super_admin
            'dashboard' => 'yes',
            'user_list' => 'yes',
            'employee' => 'yes',
            'association' => 'yes',
            'owner' => 'yes',
            'vehicles' => 'yes',
            'route_modules' => 'yes',
            'rank_modules' => 'yes',
            'fee_type' => 'yes',
            'association_fee_list' => 'yes',
            'user_avatar' => null, // Set to null or an actual path if needed
        ]);
    }

}
