<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxProgramacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_programaciones', function (Blueprint $table) {
            $table->id('IdProgramacion');
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdSolicitudSop')->nullable();
            $table->datetime('FechaProg')->nullable();
            $table->datetime('FechaRegistro')->nullable();
            $table->foreignId('IdEspecialidad')->nullable();
            $table->foreignId('IdTipoAnestesia')->nullable()->constrained('cqx_tipos_anestesia', 'IdTipoAnestesia', 'IdTipoAnestesia');
            $table->foreignId('IdSala')->nullable()->constrained('cqx_salas', 'IdSala', 'IdSala');
            $table->string('TiempoHoras')->nullable();
            $table->text('Observaciones')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_programaciones');
    }
}
