<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\EstadoCasoTableSeeder;

class CreateEpidemioEstadosCasosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EpidemioEstadosCasos', function (Blueprint $table) {
            $table->string('CodigoEpidemio',2)->primary();
            $table->string('Descripcion');
        });
        //call seeder
        $seeder = new EstadoCasoTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EpidemioEstadosCasos');
    }
}
