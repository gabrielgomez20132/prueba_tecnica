<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('currencies')->insert([
            [
                'name' => 'Dólar Estadounidense',
                'symbol' => '$',
                'exchange_rate' => 1.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Euro',
                'symbol' => '€',
                'exchange_rate' => 0.85,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Peso Mexicano',
                'symbol' => '$',
                'exchange_rate' => 20.50,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    
    }
}
