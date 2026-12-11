<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'admin@goalfield.test',
        ]);

        if (!$admin->exists) {
            $admin->name = 'Administrator';
            $admin->password = 'Admin123!';
            $admin->role = 'admin';
            $admin->save();
        }

        $user1 = User::firstOrNew([
            'email' => 'user1@goalfield.test',
        ]);

        if (!$user1->exists) {
            $user1->name = 'Customer 1';
            $user1->password = 'User123!';
            $user1->role = 'user';
            $user1->save();
        }

        $user2 = User::firstOrNew([
            'email' => 'user2@goalfield.test',
        ]);

        if (!$user2->exists) {
            $user2->name = 'Customer 2';
            $user2->password = 'User123!';
            $user2->role = 'user';
            $user2->save();
        }
    }
}