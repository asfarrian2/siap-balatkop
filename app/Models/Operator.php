<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Operator extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = "tb_akun";
    protected $primaryKey = "id_user";
    public $incrementing = false;
    protected $fillable = [
        'id_user',
        'username',
        'password',
        'nama',
        'nip',
        'tgl_lahir',
        'jabatan',
        'role',
        'status',
        'id_tahun',
    ];


    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
