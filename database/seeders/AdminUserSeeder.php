<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        if (! User::where('email', 'admin@example.com')->exists()) {
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]);
        }

        // Create member user
        if (! User::where('email', 'member@example.com')->exists()) {
            User::create([
                'name' => 'Member User',
                'email' => 'member@example.com',
                'role' => 'member',
                'password' => Hash::make('password'),
            ]);
        }
    }
}
