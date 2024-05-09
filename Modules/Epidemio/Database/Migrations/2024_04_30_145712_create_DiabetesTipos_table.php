<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\DiabetesTipoTableSeeder;

class CreateDiabetesTiposTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DiabetesTipos', function (Blueprint $table) {
            $table->string('IdTipoDiabetes',2)->primary();
            $table->string('Descripcion');
        });
        //call seeder
        $seeder = new DiabetesTipoTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('DiabetesTipos');
    }
}
