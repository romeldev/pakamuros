<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\GrupoRiesgoTableSeeder;

class CreateMGruposRiesgoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_grupos_riesgo', function (Blueprint $table) {
            $table->string('IdGrupoRiesgo')->primary();
            $table->string('Descripcion');
        });

        (new GrupoRiesgoTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_grupos_riesgo');
    }
}
