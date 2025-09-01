<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    public function users(){
        // user_roles = table of foreignKey column
        return $this->belongsToMany(User::class,'user_roles');
    }
    public $timestamps = false;
}
