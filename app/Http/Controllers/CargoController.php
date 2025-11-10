<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cargo; 

class CargoController extends Controller
{
    public function create()
    {
        return view('cargo.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'NombreCargo' => 'required|string|max:100|unique:cargos',            
        ]);
        $cargo = new Cargo();
        $cargo->NombreCargo = $request->input('NombreCargo');
        $cargo->save();
        return redirect()->route('cargos.create')->with('success', 'El cargo ha sido creadado exitosamente!');
    }
}
