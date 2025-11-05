<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class usuarios extends Controller
{
    public function mostrarFormulario()
    {
        return view('usuarios');
    }


    function procesarFormulario(Request $request){
    $datos = $request->only(['nombre', 'email', 'genero', 'color', 'fecha']);
    return view('datosAlmacenados', compact('datos'));

    }
}
