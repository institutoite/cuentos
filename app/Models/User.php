<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'nombre_nino',
        'fecha_nacimiento',
        'colegio',
        'grado',
        'mascotas',
        'telefono',
        'foto_perfil',
        'pais',
        'ciudad',
        'color_favorito',
        'comida_favorita',
        'deporte_favorito',
        'hobby_principal',
        'materia_favorita',
        'sueno_profesion',
        'idioma_nativo',
        'idiomas',
        'personaje_favorito',
        'libro_favorito',
        'animal_favorito',
        'pronombre'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'fecha_nacimiento' => 'date',
    ];
}
