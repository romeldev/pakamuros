<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\MedicamentoTableSeeder;

class CreateMMedicamentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_medicamentos', function (Blueprint $table) {
            $table->id('IdMedicamento');
            $table->string('Codigo');
            $table->string('Nombre');
            $table->string('Presentacion')->nullable();
            $table->string('Concentracion')->nullable();
            $table->string('FormaFarmaceutica')->nullable();
        });

        (new MedicamentoTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_medicamentos');
    }
}
