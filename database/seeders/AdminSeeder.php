<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Shameem', 'email' => 'admin@elsolutions.in',   'role' => 'Admin'],
            ['name' => 'Thesni',  'email' => 'thesni@elsolutions.in',  'role' => 'Sales'],
            ['name' => 'Deepthi', 'email' => 'deepthi@elsolutions.in', 'role' => 'Support'],
            ['name' => 'Viewer',  'email' => 'viewer@elsolutions.in',  'role' => 'Viewer'],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles([$data['role']]);
        }
    }
}
