<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxDiagComorbilidadSolicitudSalaOperacionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_comorbilidad_solicitud_sala_operacion', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('diagnostico_id')->unsigned();
            $table->foreignId('solicitud_id')->constrained('cqx_solicitud_sala_operaciones');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_comorbilidad_solicitud_sala_operacion');
    }
}
