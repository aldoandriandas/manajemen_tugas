<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'jabatan',
        'is_tugas',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * 1 USER = 1 TUGAS
     */
    public function tugas()
    {
        return $this->hasOne(Tugas::class);
    }
}
