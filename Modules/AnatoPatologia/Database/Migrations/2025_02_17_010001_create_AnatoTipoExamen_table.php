<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoTipoExamenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoTipoExamen', function (Blueprint $table) {
            $table->id('IdTipoExamen');
            $table->string('Descripcion');
        });

        // Insertar datos directamente después de la creación de la tabla
        DB::connection('sigh')->table('AnatoTipoExamen')->insert([
            ['Descripcion' => 'ECOGRAFIA'],//1
            ['Descripcion' => 'RADIOGRAFIA'],//2
            ['Descripcion' => 'RESONANCIA MAGNÉTICA'],//3
            ['Descripcion' => 'TOMOGRAFIA'],//4
        ]);
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoTipoExamen');
    }
}
