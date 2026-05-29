<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visite extends Model
{
     protected $fillable = [
        'nom',
        'age',
        'ville',
        'adresse'
    ];
    protected $table = 'visite';
    
}
