<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'id' => (string) Str::uuid(),
                'name' => 'Master Admin',
                'username' => 'admin1',
                'email' => 'admin1@panen.test',
                'password' => Hash::make('admin 123$'),
                'role' => 'admin',
                'phone' => '081234567890',
                'is_verified' => true,
                'is_active' => true,
            ],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Petani Lembang (Demo)',
                'username' => 'petani1',
                'email' => 'petani1@panen.test',
                'password' => Hash::make('petani$1'),
                'role' => 'petani',
                'phone' => '081234567891',
                'is_verified' => true,
                'is_active' => true,
            ],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Kurir Distribusi 1 (Demo)',
                'username' => 'distribusi1',
                'email' => 'distribusi1@panen.test',
                'password' => Hash::make('distribusi$1'),
                'role' => 'pengantar',
                'phone' => '081234567892',
                'is_verified' => true,
                'is_active' => true,
            ],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Pengepul Supermarket (Demo)',
                'username' => 'pengepul1',
                'email' => 'pengepul1@panen.test',
                'password' => Hash::make('pengepul$1'),
                'role' => 'pengepul',
                'phone' => '081234567893',
                'is_verified' => true,
                'is_active' => true,
            ],
        ];

        foreach ($users as $userData) {
            $existing = User::where('username', $userData['username'])->first();
            if ($existing) {
                $existing->update($userData);
            } else {
                User::create($userData);
            }
        }
    }
}

