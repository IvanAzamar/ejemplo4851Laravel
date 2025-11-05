<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fecha;

class Ejemplo2Controller extends Controller
{
    public function formulario()
    {
        return view('ejemplo02.fecha');
    }

    public function procesar(Request $request)
    {
        $datos = $request->validate([
            'fecha' => 'required|date',
        ]);
        $fechaGuardada = Fecha::create($datos);
        return view('ejemplo02.autoriza', ['datos' => $fechaGuardada]);
    }
}
