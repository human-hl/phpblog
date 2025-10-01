<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');

        $author = User::firstOrCreate(
            ['email' => 'author@example.com'],
            [
                'name' => 'Author',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $author->assignRole('author');

        for ($i = 1; $i <= 10; $i++) {
            $u = User::firstOrCreate(
                ['email' => "user{$i}@example.com"],
                [
                    'name' => "User{$i}",
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
            $u->assignRole('user');
        }
    }
}
