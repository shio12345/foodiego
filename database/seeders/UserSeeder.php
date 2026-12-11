<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'FoodieGo Admin',
                'email' => 'admin@foodiego.test',
                'role' => User::ROLE_ADMIN,
                'phone' => '09171234567',
                'address' => 'FoodieGo HQ, Makati City',
            ],
            [
                'name' => 'Kitchen Staff',
                'email' => 'kitchen@foodiego.test',
                'role' => User::ROLE_KITCHEN,
                'phone' => '09171234568',
                'address' => 'FoodieGo Kitchen, Makati City',
            ],
            [
                'name' => 'Delivery Rider',
                'email' => 'rider@foodiego.test',
                'role' => User::ROLE_RIDER,
                'phone' => '09171234569',
                'address' => 'FoodieGo Hub, Makati City',
            ],
        ];

        foreach ($users as $user) {
            User::create(array_merge($user, [
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'is_active' => true,
            ]));
        }
    }
}
