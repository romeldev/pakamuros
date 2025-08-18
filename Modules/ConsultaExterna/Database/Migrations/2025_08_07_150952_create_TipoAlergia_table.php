<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTipoAlergiaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('TipoAlergia', function (Blueprint $table) {
            $table->id('IdTipoAlergia');
            $table->string('Descripcion')->nullable();
        });
        DB::table('TipoAlergia')->insert([
            ['Descripcion' => 'Alergia a medicamentos'],
            ['Descripcion' => 'Alergia alimentaria'],
            ['Descripcion' => 'Alergia ambiental'],
            ['Descripcion' => 'Alergia a insectos'],
            ['Descripcion' => 'Alergia por contacto'],
            ['Descripcion' => 'Alergia ocupacional '],
            ['Descripcion' => 'Alergia a látex'],
            ['Descripcion' => 'Alergia a vacunas'],
            ['Descripcion' => 'Alergia a animales'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('TipoAlergia');
    }
}
