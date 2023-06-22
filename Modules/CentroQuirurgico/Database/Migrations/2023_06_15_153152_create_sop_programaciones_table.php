<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSopProgramacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_sop_programaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cab_id')->constrainted('cqx_sop_cabecera');
            $table->unsignedBigInteger('solicitud_id')->nullable()->constrainted('cqx_solicitud_sala_operaciones');
            $table->unsignedBigInteger('estado_id')->constrainted('cqx_sopp_estados');
            $table->unsignedBigInteger('turno_id')->constrainted('cqx_turnos');
            $table->integer('orden')->nullable();
            $table->unsignedBigInteger('paciente_id');
            $table->unsignedBigInteger('hc');
            $table->unsignedBigInteger('atencion_id');
            $table->unsignedBigInteger('cuenta_id');
            $table->unsignedInteger('edad');
            $table->unsignedTinyInteger('edad_tipo_id');
            $table->unsignedInteger('tiempo');
            $table->unsignedTinyInteger('tipo_edad_id');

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
        Schema::dropIfExists('cqx_sop_programaciones');
    }
}
