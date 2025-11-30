<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {

        $adminRole = Role::where('name', 'Administrador')->first();
        $employeeRole = Role::where('name', 'Empleado')->first();
        $customerRole = Role::where('name', 'Cliente')->first();

        User::create(
            [
                'name' => 'Jhon Doe',
                'email' => 'correo@email.com',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
            ], );

        User::create(            [
                'name' => 'Empleado',
                'email' => 'correo1@email.com',
                'password' => Hash::make('password'),
                'role_id' => $employeeRole->id,
        ]);

        User::create(            [
                'name' => 'Cliente',
                'email' => 'correo2@email.com',
                'password' => Hash::make('password'),
                'role_id' => $customerRole->id,
        ]);
    }
}
