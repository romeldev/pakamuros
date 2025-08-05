<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTiposAntecedentesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('TiposAntecedentes', function (Blueprint $table) {
            $table->id('IdTipoAntecedente');
            $table->string( 'Descripcion')->nullable();
        });

         DB::table('TiposAntecedentes')->insert([
            ['Descripcion' => 'Patológicos'],
            ['Descripcion' => 'Familiar Padre'],
            ['Descripcion' => 'Familiar Madre'],
            ['Descripcion' => 'Familiar Hermano'],
            ['Descripcion' => 'Quirúrgicos'],
            ['Descripcion' => 'Ginecológicos'],
            ['Descripcion' => 'Obstetricos'],
            ['Descripcion' => 'Fisiológicos'],
            ['Descripcion' => 'Económicos'],
            ['Descripcion' => 'Alergia a medicamentos'],
            ['Descripcion' => 'Alergia alimentaria'],
            ['Descripcion' => 'Alergia ambiental'],
            ['Descripcion' => 'Alergia a insectos'],
            ['Descripcion' => 'Alergia por contacto'],
            ['Descripcion' => 'Alergia ocupacional'],
            ['Descripcion' => 'Alergia a látex'],
            ['Descripcion' => 'Alergia a vacunas'],
            ['Descripcion' => 'Alergia a animales'],
            ['Descripcion' => 'Hábitos'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('TiposAntecedentes');
    }
}
