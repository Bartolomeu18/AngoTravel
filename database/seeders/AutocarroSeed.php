<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\autocarros;

class AutocarroSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Toyota Coaster - Luanda
        if(!autocarros::where('matricula','ABC-123-LD')->first()){
            autocarros::create([
                'matricula'   => 'ABC-123-LD',
                'lugares_total'  => 30,
                'modelo'       => 'Toyota Coaster',
                'provincia_id'=> 1, // Luanda
            ]);
        }

        // Yutong - Benguela
        if(!autocarros::where('matricula','DEF-456-BG')->first()){
            autocarros::create([
                'matricula'   => 'DEF-456-BG',
                'lugares_total'  => 55,
                'modelo'       => 'Yutong',
                'provincia_id'=> 2, // Benguela
            ]);
        }

        // Marcopolo - Huambo
        if(!autocarros::where('matricula','GHI-789-HB')->first()){
            autocarros::create([
                'matricula'   => 'GHI-789-HB',
                'lugares_total'  => 60,
                'modelo'       => 'Marcopolo',
                'provincia_id'=> 3, // Huambo
            ]);
        }

        // Hyundai County - Huila
        if(!autocarros::where('matricula','JKL-321-HL')->first()){
            autocarros::create([
                'matricula'   => 'JKL-321-HL',
                'lugares_total'  => 28,
                'modelo'       => 'Hyundai County',
                'provincia_id'=> 4, // Huila
            ]);
        }

        // Kia Granbird - Cabinda
        if(!autocarros::where('matricula','MNO-654-CB')->first()){
            autocarros::create([
                'matricula'   => 'MNO-654-CB',
                'lugares_total'  => 50,
                'modelo'       => 'Kia Granbird',
                'provincia_id'=> 5, // Cabinda
            ]);
        }
    }
}

