<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class autocarros extends Model
{
   protected $fillabel = [
            'matricula',
            'modelo',
            'lugares_total',
            'provincia_id', 
           'status', 
   ];
   function racionamento(){

    return $this->belongTo(provincias::class);
   }
}
