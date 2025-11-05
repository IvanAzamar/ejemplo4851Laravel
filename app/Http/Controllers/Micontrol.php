<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Micontrol extends Controller
{
    public function index(){
        $mensaje="dato desde el controlador";
        return view('mi-vista',['mensaje'=>$mensaje]);
    }
}
