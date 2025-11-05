<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Auth;

use Illuminate\Database\Eloquent\Model;

class User2 extends Auth
{
    protected $fillable=['username','password'];
    protected $hidden=['password'];
    
}
