<?php

namespace App\Http\Controllers\Ejemplo03;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FormularioEjemplo;

class Ejemplo03Controller extends Controller
{
    public function create(){
        return view('ejemplo03.formulario');
    }

    public function store(Request $req){
$req->validate([
    'opcion_lista'=>'required|string',
    'comentarios'=>'required|string',
    'opcion_radio'=>'required|string',
    'fecha'=>'required|date',
    'hora'=>'required',
    ]);
    FormularioEjemplo::create($req->all());
    return redirect()->back()->with('success','Datos registrados');
    } 
}
