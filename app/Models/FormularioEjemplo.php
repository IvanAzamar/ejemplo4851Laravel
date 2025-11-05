<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormularioEjemplo extends Model
{
    protected $fillable=[
        'opcion_lista',
        'comentarios',
        'opcion_radio',
        'fecha',
        'hora',
    ];
}
