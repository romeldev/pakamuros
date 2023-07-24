<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConsecuenciasNoTratamientoSolicitudSalaOpeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_consecuencias_notratamiento_ssop', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solicitud_id')->constrained('cqx_solicitud_sala_operaciones');
            $table->foreignId('consecuencia_id')->constrained('cqx_consecuencias_notratamiento');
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
        Schema::dropIfExists('cqx_consecuencias_notratamiento_ssop');
    }
}
