<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\provincias;
class provinciaSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $provincias = [
            ['name' => 'Luanda',   'num_autocarros' => 5],
            ['name' => 'Benguela', 'num_autocarros' => 5],
            ['name' => 'Huambo',   'num_autocarros' => 5],
            ['name' => 'Huíla',    'num_autocarros' => 5],
            ['name' => 'Malanje',  'num_autocarros' => 5],
        ];

        foreach ($provincias as $provincia) {
            if (!provincias::where('name', $provincia['name'])->first()) {
                provincias::create($provincia);
            }
        }
    
    }
}
