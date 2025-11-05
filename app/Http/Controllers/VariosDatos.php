<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VariosDatos extends Controller
{
    public function index(){
        $nombre="Ivan";
        $cursos=['Laravel','NodeJs','PERL'];
        //return view('datosMultiples',['nombre'=>$nombre,'cursos'=>$cursos]);
    return view('datosMultiples',compact('nombre','cursos'));
    }
}
