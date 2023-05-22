<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Seeder;
use Modules\Emergencia\Database\Seeders\RecetaFrecuenciaTableSeeder;

class CreateRecetaFrecuenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('receta_frecuencias', function (Blueprint $table) {
            $table->id('IdFrecuencia');
            $table->string('Descripcion');
            $table->string('Factor')->nullable();
            $table->boolean('SeCalcula')->default(true);
        });

        // $this->call(
        //     RecetaFrecuenciaTableSeeder::class,
        // );

        $seeder = new RecetaFrecuenciaTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('receta_frecuencias');
    }
}
