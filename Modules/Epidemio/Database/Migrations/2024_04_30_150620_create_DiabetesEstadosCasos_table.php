<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\DiabetesEstadoCasoTableSeeder;

class CreateDiabetesEstadosCasosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DiabetesEstadosCasos', function (Blueprint $table) {
            $table->string('IdEstadoCaso',2)->primary();
            $table->string('Descripcion');
        });
        //call seeder
        $seeder = new DiabetesEstadoCasoTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('DiabetesEstadosCasos');
    }
}
