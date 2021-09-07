<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOxPrescripcionEstados extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_prescripcion_estados', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
        });
        DB::table('ox_prescripcion_estados')->insert(
            [
                ['nombre' => 'Abierto'],
                ['nombre' => 'Por contabilizar'],
                ['nombre' => 'Cerrado'],
                ['nombre' => 'Finalizado'],
                ['nombre' => 'Baja'],
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_prescripcion_estados');
    }
}
