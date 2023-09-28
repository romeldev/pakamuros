<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\InsumoTableSeeder;

class CreateMInsumosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_insumos', function (Blueprint $table) {
            $table->id('IdInsumo');
            $table->string('Codigo');
            $table->string('Nombre');
            $table->string('Presentacion')->nullable();
            $table->string('Concentracion')->nullable();
            $table->string('FormaFarmaceutica')->nullable();
        });

        (new InsumoTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_insumos');
    }
}
