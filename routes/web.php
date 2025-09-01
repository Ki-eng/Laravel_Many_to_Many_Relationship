<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;

Route::resource('roles',RoleController::class);

Route::resource('users',UserController::class);



Route::get('/', function () {
    return view('welcome');
});
