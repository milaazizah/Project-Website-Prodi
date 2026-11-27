<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $username = env('ADMIN_USERNAME');
        $password = env('ADMIN_PASSWORD');


        User::updateOrCreate(
            ['username' => $username],
            [
                'name'     => 'Administrator Prodi',
                'password' => Hash::make($password),
                'role'     => 'super_admin',
            ]
        );
    }
}