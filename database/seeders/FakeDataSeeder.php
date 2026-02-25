<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FakeDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'User',
                'email' => 'user@example.com',
                'password' => bcrypt('password123'),
            ],
        ]);

        DB::table('currencies')->insert([
            [
                'name' => 'BTC',
            ],
            [
                'name' => 'ETH',
            ],
        ]);

        DB::table('wallets')->insert([
            [
                'balance' => 1500,
                'user_id' => 1,
                'currency_id' => 1
            ],
            [
                'balance' => 1000,
                'user_id' => 1,
                'currency_id' => 2
            ],
        ]);

    }
}
