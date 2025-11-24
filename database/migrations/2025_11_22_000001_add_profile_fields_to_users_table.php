<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nombre_nino')->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('colegio')->nullable();
            $table->string('grado')->nullable();
            $table->string('mascotas')->nullable(); // coma separada
            $table->string('telefono')->nullable(); // nunca se muestra en cuento
            $table->string('foto_perfil')->nullable(); // path almacenamiento
            $table->string('pais')->nullable();
            $table->string('ciudad')->nullable();
            $table->string('color_favorito')->nullable();
            $table->string('comida_favorita')->nullable();
            // Campos extra integrados (se eliminó migración separada)
            $table->string('deporte_favorito')->nullable();
            $table->string('hobby_principal')->nullable();
            $table->string('materia_favorita')->nullable();
            $table->string('sueno_profesion')->nullable();
            $table->string('idioma_nativo')->nullable();
            $table->string('idiomas')->nullable(); // lista separada por coma
            $table->string('personaje_favorito')->nullable();
            $table->string('libro_favorito')->nullable();
            $table->string('animal_favorito')->nullable();
            $table->string('pronombre')->nullable(); // el/ella/elle
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nombre_nino','fecha_nacimiento','colegio','grado','mascotas','telefono','foto_perfil','pais','ciudad','color_favorito','comida_favorita',
                'deporte_favorito','hobby_principal','materia_favorita','sueno_profesion','idioma_nativo','idiomas','personaje_favorito','libro_favorito','animal_favorito','pronombre'
            ]);
        });
    }
};
