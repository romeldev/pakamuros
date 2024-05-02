<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\IndicadorCumplimientoTableSeeder;

class CreateEpidemioIndicadoresCumplimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EpidemioIndicadoresCumplimientos', function (Blueprint $table) {
            $table->string('CodigoEpidemio',2)->primary();
            $table->string('Descripcion');
        });
        //call seeder
        $seeder = new IndicadorCumplimientoTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EpidemioIndicadoresCumplimientos');
    }
}
