<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    public function roles(){
        // user_roles = table of foreignKey column
        return $this->belongsToMany(Role::class,'user_roles');
    }
    public $timestamps = false;
}
