<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'nim',
        'password',
        'role',
        'no_hp',
        'alamat',
        'foto',
    ];


    protected $hidden = [
        'password',
        'remember_token',
    ];
}
