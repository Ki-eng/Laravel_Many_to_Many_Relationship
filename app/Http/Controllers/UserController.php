<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        // roles = function name in user model file

        $users = User::get();
        foreach($users as $user){
           echo "Name : ". $user->name . "<br>";
           echo "Email : ".$user->email . "<br>";
           foreach($user->roles as $role){
               echo $role->role_name . "<br>";
           }
           echo "<hr>";
        }

        // $users = User::get();
        // foreach($users as $user){
        //    echo "Name : ". $user->name . "<br>";
        //    echo "Email : ".$user->email . "<br>";
        //    echo "<hr>";
        // }
        // $users = User::find(1);
        // // return $users->roles ;

        // foreach($users->roles as $role){
        //    echo $role->role_name . "<br>";
        // }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //  sync() use to add,update or delete role

        $user = User::find(2);
        $user->roles()->sync([2,3]);


        // to remove a role of a user

        // $user = User::find(3);
        // $user->roles()->detach();


        // to remove a role of more than 1 of a user

        // $user = User::find(2);
        // $roles = [1,2];
        // $user->roles()->detach($roles);

        //  to assign a role to a user

        // $user = User::find(3);
        // $roles = [1,2];
        // $user->roles()->attach($roles);


        // $user = User::find(1);
        // $user->roles()->attach(3);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
