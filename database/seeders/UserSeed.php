<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'administrador',
            'lastname' => 'sistema',
            'document' => '1754704060',
            'tituloacademico' => 'Ing',
            'telefono' => '0998069285',
            'email' => 'admin@admin.com',
            'estado' => 'Activo',
            'password' => bcrypt('1754704060')
        ])->assignRole('Administrador', 'Docente');
    }
}