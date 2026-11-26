<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Password disimpan dalam bentuk HASH (bcrypt), bukan teks biasa.
        User::updateOrCreate(
            ['email' => 'admin@kursusku.test'],
            [
                'name'     => 'Admin KursusKu',
                'password' => Hash::make('Admin12345'),
            ]
        );
    }
}
