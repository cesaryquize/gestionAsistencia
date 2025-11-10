<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Area; 

class AreaController extends Controller
{
    public function create()
    {
        return view('areas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'Descripcion' => 'required|string|max:255|unique:areas',
        ]);
        $area = new Area();
        $area->Descripcion = $request->input('Descripcion');
        $area->save();
        return redirect()->route('areas.create')->with('success', 'El area ha sido creadado exitosamente!');
    }
}