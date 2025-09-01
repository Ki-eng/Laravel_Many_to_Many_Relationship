<?php

namespace Database\Seeders;

use App\Models\UserRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File; 


class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $json = File::get(path:'database/json/userrole.json');

        $data = collect(json_decode($json));

        $data->each(function($role){
            UserRole::create([
                'user_id' => $role->userId,
                'role_id' => $role->roleId
            ]);
        });
    }
}
