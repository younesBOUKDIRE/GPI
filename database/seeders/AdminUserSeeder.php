<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Check if admin already exists to avoid duplicates
        if (!User::where('email', 'younes.boukdir.3@gmail.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'younes.boukdir.3@gmail.com',
                'password' => Hash::make('admin0000'), // Use a strong password
            ]);
        }
    }
}
