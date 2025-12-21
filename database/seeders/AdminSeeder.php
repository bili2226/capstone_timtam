<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin already exists to avoid duplication if run multiple times
        $admin = User::where('username', 'admin')->first();

        if (!$admin) {
            User::create([
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@sinergi.com', // Dummy email required by schema
                'password' => 'password', // 'hashed' cast in User model handles hashing
                'role' => 'admin',
            ]);
            $this->command->info('Admin user created (username: admin, password: password)');
        } else {
            // Update password in case it was double-hashed or needs reset
            $admin->update([
                'password' => 'password',
            ]);
            $this->command->info('Admin user updated (username: admin, password: password)');
        }
    }
}
