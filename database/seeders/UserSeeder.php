<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name'  => 'Super Admin',
                'email' => 'superadmin@nusadaya.com',
                'role'  => 'superadmin',
                'nip'   => '0000000001',
            ],
            [
                'name'  => 'Admin',
                'email' => 'admin@nusadaya.com',
                'role'  => 'admin',
                'nip'   => '0000000002',
            ],
            [
                'name'  => 'User UP',
                'email' => 'up@nusadaya.com',
                'role'  => 'up',
                'nip'   => '0000000003',
            ],
            [
                'name'  => 'User UID',
                'email' => 'uid@nusadaya.com',
                'role'  => 'uid',
                'nip'   => '0000000004',
            ],
            [
                'name'  => 'User UL',
                'email' => 'ul@nusadaya.com',
                'role'  => 'ul',
                'nip'   => '0000000005',
            ],
            [
                'name'  => 'Petugas',
                'email' => 'petugas@nusadaya.com',
                'role'  => 'petugas',
                'nip'   => '0000000006',
            ],
            [
                'name'  => 'pabannu',
                'email' => 'pabannu@gmail.com',
                'role'  => 'petugas',
                'nip'   => '0000000007',
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                [
                    'id'       => (string) Str::uuid(),
                    'name'     => $user['name'],
                    'nip'      => $user['nip'],
                    'password' => Hash::make('password'),
                    'role'     => $user['role'],
                    'phone'    => '081234567890',
                    'image'    => null,
                ]
            );
        }
    }
}
