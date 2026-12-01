<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin', 'email' => 'admin@gmail.com', 'password' => 'password123', 'role' => 'admin'],
            ['name' => 'Perawat', 'email' => 'perawat@gmail.com', 'password' => 'password123', 'role' => 'nurse'],
            ['name' => 'Dokter Umum', 'email' => 'umum@gmail.com', 'password' => 'password123', 'role' => 'general_doctor'],
            ['name' => 'Dokter Spesialis', 'email' => 'spesialis@gmail.com', 'password' => 'password123', 'role' => 'specialist_doctor'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => $user['password'],
                    'role' => $user['role'],
                ]
            );
        }
    }
}