<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\PasoSemaforoTableSeeder;

class CreatePasosSemaforoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('pasos_semaforo', function (Blueprint $table) {
            $table->id('IdPaso');
            $table->string('Descripcion');
            $table->string('Color');
        });

        (new PasoSemaforoTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('pasos_semaforo');
    }
}
