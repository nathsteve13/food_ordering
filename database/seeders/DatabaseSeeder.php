<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Demo data: one admin, one customer, the menu and a few orders.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'address' => 'Jl. Raya Kalirungkut, Surabaya',
                'phone_numeber' => '081200000001',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Demo Customer',
                'email' => 'customer@example.com',
                'address' => 'Jl. Tenggilis Mejoyo, Surabaya',
                'phone_numeber' => '081200000002',
                'username' => 'customer',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->call([
            categories::class,
            menu::class,
            ingredients::class,
            menus_has_ingredients::class,
            order::class,
            TransactionSeeder::class,
            DetailTransactionSeeder::class,
        ]);
    }
}
