<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class provincias extends Model
{
 protected $fillable = [
    'name',
    'num_autocarros',
 ];

 function relacionamento(){
   $this->hasMany(autocarros::class);
 }
}
