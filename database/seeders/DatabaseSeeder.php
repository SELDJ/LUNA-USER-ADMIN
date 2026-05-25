<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Admin@123');

        $admin = User::create([
            'fullname' => 'System Administrator',
            'username' => 'admin',
            'password' => $password,
            'role'     => 'admin',
        ]);

        User::create([
            'fullname' => 'Anna Santos',
            'username' => 'anna',
            'password' => $password,
            'role'     => 'user',
        ]);

        User::create([
            'fullname' => 'John Dela Cruz',
            'username' => 'john',
            'password' => $password,
            'role'     => 'user',
        ]);

        User::create([
            'fullname' => 'Mika Reyes',
            'username' => 'mika',
            'password' => $password,
            'role'     => 'user',
        ]);

        ActivityLog::create(['user_id' => $admin->id, 'username' => 'admin', 'activity' => 'Login']);
        ActivityLog::create(['user_id' => $admin->id, 'username' => 'admin', 'activity' => 'Add User Anna Santos']);
        ActivityLog::create(['user_id' => $admin->id, 'username' => 'admin', 'activity' => 'Delete User Mika Reyes']);
        ActivityLog::create(['user_id' => $admin->id, 'username' => 'admin', 'activity' => 'Logout']);
    }
}
