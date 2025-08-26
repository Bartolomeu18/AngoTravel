<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UserSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
     if(!User::where('email','Pedro@gmail.com')->first()){
        User::create([
   'name' => 'Mateua Pedro',
    'email' => 'Pedro@gmail.com',
    'telefone'=> '990812687',
    'bi_passaporte' =>'03003392HA080',
    'endereco' => 'Benfica/Luanda',
    'password'=>hash::make('eu_ADMIN'), 
    'role'=>'admin',
        ]);
       }
       if(!User::where('email','Bartolomeunhongo@gmail.com')->first()){
        User::create([
   'name' => 'Bartolomeu Sebastião',
    'email' => 'Bartolomeunhongo@gmail.com',
    'telefone'=> '937812687',
    'bi_passaporte' =>'02007792LA050',
    'endereco' => 'talatona/Luanda',
    'password'=>hash::make('eu_Bartolomeu'), 
    'role'=>'agente',
        ]);
       }

       if(!User::where('email','Manuel@gmail.com')->first()){
        User::create([
   'name' => 'Manuel Raul',
    'email' => 'Manuel@gmail.com',
    'telefone'=> '937812687',
    'bi_passaporte' =>'02003392CA050',
    'endereco' => 'talatona/Luanda',
    'password'=>hash::make('eu_Manuel'), 
    'role'=>'passageiro',
        ]);
       }
    }
}
