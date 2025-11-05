<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class UsuarioController extends Controller
{
    public function crearUsuarioConHerramientas()
    {
        $usuario = Usuario::create([
            'nombre' => 'Carlos Pérez',
            'correo' => 'carlos@example.com',
        ]);

        $usuario->herramientas()->createMany([
            ['nombre' => 'Taladro', 'descripcion' => 'Taladro inalámbrico'],
            ['nombre' => 'Sierra', 'descripcion' => 'Sierra circular para madera'],
        ]);

        return '✅ Usuario con herramientas creado correctamente.';
    }

    public function verUsuario()
    {
        $usuario = Usuario::with('herramientas')->latest()->first();
        return response()->json($usuario);
    }
}
