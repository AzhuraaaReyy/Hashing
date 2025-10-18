<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class UserSecure extends Authenticatable
{
    //
    protected $table = 'usersecure';
    protected $fillable = [
        'username',
        'password',
        'pwd_enkrip',
        'hash_value',
        'salt_value',
        'final_hash',
        'decrypt'
    ];

    public $timestamps = false;
}
