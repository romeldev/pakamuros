<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\CentroQuirurgico\Models\RQTipo;

class CreateCqxRQTiposTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CqxRQTipos', function (Blueprint $table) {
            $table->unsignedInteger('IdTipo')->primary();
            $table->string('Descripcion');
        });
        RQTipo::insert([
            ['Descripcion' => 'CARDIOLÓGICOS'],
            ['Descripcion' => 'ANESTESIOLOGICOS'],
            ['Descripcion' => 'OTROS'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('CqxRQTipos');
    }
}
