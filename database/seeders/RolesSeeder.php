<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\permission;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roleadministrador = Role::create(['name' => 'Administrador']);
        $rolecordinador = Role::create(['name' => 'Cordinador']);

        $roledocente = Role::create(['name' => 'Docente']);
        $roleestudiente = Role::create(['name' => 'Estudiante']);

        permission::create(['name' => 'accesofull'])->syncRoles($roleadministrador);
        permission::create(['name' => 'cordinador'])->syncRoles([$rolecordinador, $roleadministrador]);
        permission::create(['name' => 'docente'])->syncRoles([$roledocente, $rolecordinador, $roleadministrador]);
        permission::create(['name' => 'estudiante'])->syncRoles([$roleestudiente, $roledocente, $rolecordinador, $roleadministrador]);
        
    }
}
