<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@booksales.test'],
            [
                'name' => 'Admin BookSales',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@booksales.test'],
            [
                'name' => 'Customer BookSales',
                'password' => Hash::make('customer123'),
                'role' => 'customer',
            ]
        );
    }
}
