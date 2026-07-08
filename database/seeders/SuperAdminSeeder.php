<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\User;


class SuperAdminSeeder extends Seeder
{

    public function run(): void
    {


        User::create([

            'name' => 'Super Admin',

            'email' => 'superadmin@test.com',

            'password' => 'password',

            'role' => 'SuperAdmin',

            'company_id' => null

        ]);


    }

}