<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSopProgramacionTurnoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_sop_programacion_turno', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('programacion_cab_id')->constrained('cqx_sop_programaciones_cab');
            $table->foreignId('turno_id')->constrained('cqx_turnos');
            $table->unsignedBigInteger('empleado_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_sop_programacion_turno');
    }
}
