<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['cccd' => '000000000001'],
            [
                'name' => 'Quản trị viên',
                'password' => Hash::make(User::DEFAULT_PASSWORD),
                'role' => 'admin',
                'must_change_password' => true,
            ]
        );
    }
}
