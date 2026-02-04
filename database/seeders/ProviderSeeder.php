<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Provider;

class ProviderSeeder extends Seeder
{
    public function run(): void
    {
        Provider::insert([
            ['name' => 'Gas Express'],
            ['name' => 'Energía del Norte'],
            ['name' => 'Transportes Diamante'],
            ['name' => 'Servicios Administrativos REPSA'],
            ['name' => 'Combustibles del Bajío'],
        ]);
    }
}
