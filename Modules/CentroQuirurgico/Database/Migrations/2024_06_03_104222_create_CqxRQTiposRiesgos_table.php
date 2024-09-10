<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\CentroQuirurgico\Models\RQTipoRiesgo;

class CreateCqxRQTiposRiesgosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CqxRQTiposRiesgos', function (Blueprint $table) {
            $table->id('IdTipoRiesgo');
            $table->string('Descripcion');
            $table->string('Color');
        });
        RQTipoRiesgo::insert([
            ['Descripcion' => 'BAJO', 'Color' => '#77C97A'],
            ['Descripcion' => 'MODERADO', 'Color' => '#F7D468'],
            ['Descripcion' => 'ALTO', 'Color' => '#FC928B'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('CqxRQTiposRiesgos');
    }
}
