<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\DiabetesTipoSeguroTableSeeder;

class CreateDiabetesTiposSegurosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DiabetesTiposSeguros', function (Blueprint $table) {
            $table->string('IdTipoSeguro',2)->primary();
            $table->string('Descripcion');
        });
        //call seeder
        $seeder = new DiabetesTipoSeguroTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('DiabetesTiposSeguros');
    }
}
