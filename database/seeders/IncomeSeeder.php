<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Income;

class IncomeSeeder extends Seeder
{
    public function run(): void
    {
        Income::insert([
            ['provider_id' => 1, 'amount' => 25000, 'concept' => 'Venta gas LP', 'date' => now(), 'description' => 'Ingreso mensual'],
            ['provider_id' => 2, 'amount' => 18000, 'concept' => 'Servicio energía', 'date' => now(), 'description' => 'Ingreso mensual'],
            ['provider_id' => 3, 'amount' => 32000, 'concept' => 'Transporte', 'date' => now(), 'description' => 'Ingreso mensual'],
        ]);
    }
}
