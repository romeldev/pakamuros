<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxAsistenteSolicitudSalaOperacionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_asistente_solicitud_sala_operacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solicitud_id')->constrained('cqx_solicitud_sala_operaciones');
            $table->foreignId('asistente_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_asistente_solicitud_sala_operacion');
    }
}
