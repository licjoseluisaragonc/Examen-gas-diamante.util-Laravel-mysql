<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Expense;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        Expense::insert([
            ['provider_id' => 1, 'amount' => 8000, 'concept' => 'Compra gas', 'date' => now(), 'description' => 'Gasto operativo'],
            ['provider_id' => 2, 'amount' => 5000, 'concept' => 'Pago energía', 'date' => now(), 'description' => 'Gasto mensual'],
            ['provider_id' => 3, 'amount' => 7000, 'concept' => 'Combustible', 'date' => now(), 'description' => 'Gasto mensual'],
        ]);
    }
}
