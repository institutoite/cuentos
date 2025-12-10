<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('email','demo@cuentos.test')->exists()) {
            return; // ya creado
        }

        User::create([
            'name' => 'Usuario Demo',
            'email' => 'demo@demo.com',
            'password' => Hash::make('123456'),
            'nombre_nino' => 'Alex',
            'pronombre' => 'él',
            'fecha_nacimiento' => '2016-05-12',
            'colegio' => 'Colegio Imaginario',
            'grado' => '5º',
            'mascotas' => 'Luna, Max',
            'color_favorito' => 'Azul',
            'comida_favorita' => 'Pasta',
            'deporte_favorito' => 'Fútbol',
            'hobby_principal' => 'Dibujar',
            'materia_favorita' => 'Ciencias',
            'sueno_profesion' => 'Astronauta',
            'idioma_nativo' => 'Español',
            'idiomas' => 'Inglés, Francés',
            'personaje_favorito' => 'Harry Potter',
            'libro_favorito' => 'La piedra filosofal',
            'animal_favorito' => 'Delfín',
            'is_pro' => true,
        ]);
    }
}
