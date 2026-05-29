<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visite;

class VisiteController extends Controller
{
    public function store(Request $request){
        Visite::create([
            'nom' => $request->nom,
            'age' => $request->age,
            'ville' => $request->ville,
            'adresse' => $request->adresse
        ]);
    }
}
