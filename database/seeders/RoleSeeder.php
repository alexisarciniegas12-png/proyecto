<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create(['name' => 'Administrador']);
        Role::create(['name' => 'Empleado']);
        Role::create(['name' => 'Cliente']);
    }
}
