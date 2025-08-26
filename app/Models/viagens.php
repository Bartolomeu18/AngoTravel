<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class viagens extends Model
{
       protected $fillable = [
        'codigo',
        'autocarro_id',
        'provincia_origem_id',
        'provincia_destino_id',
        'data_partida',
        'hora_partida',
        'data_chegada',
        'hora_chegada',
        'preco',
        'lugares_disponiveis',
        'status',
        'criado_por'
    ];
}
