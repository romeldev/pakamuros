<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\TipoSeguroTableSeeder;

class CreateEpidemioTiposSegurosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EpidemioTiposSeguros', function (Blueprint $table) {
            $table->string('CodigoEpidemio',2)->primary();
            $table->string('Descripcion');
        });
        //call seeder
        $seeder = new TipoSeguroTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EpidemioTiposSeguros');
    }
}
