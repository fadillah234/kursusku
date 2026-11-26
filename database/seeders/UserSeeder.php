<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kursusku.test'],
            [
                'name' => 'Administrator KursusKu',
                'username' => 'admin',
                'role' => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa@kursusku.test'],
            [
                'name' => 'Mahasiswa PTIK',
                'username' => 'mahasiswa',
                'role' => 'user',
                'password' => Hash::make('user123'),
            ]
        );
    }
}
