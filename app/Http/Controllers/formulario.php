<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class formulario extends Controller
{
    public function showForm()
    {
        return view('formulario');
    }

    public function handleForm(Request $request)
    {
        $nombre = $request->input('nombre');
        return view('resultado', ['nombre' => $nombre]);
    }
}
