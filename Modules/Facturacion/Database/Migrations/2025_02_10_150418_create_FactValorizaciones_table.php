<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFactValorizacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('FactValorizaciones', function (Blueprint $table) {
            $table->id('IdValorizacion');
            $table->string('Nombre')->nullable();
            $table->datetime('FechaRegistro');
            $table->decimal('TotalSolicitado', 8, 2);
            $table->decimal('TotalDespachado', 8, 2);
            $table->string('TipoRecurso');
            $table->string('IdRecurso')->nullable();
            $table->string('CodigoRecurso')->nullable();
            $table->foreignId('IdEstado')->constrained('FactEstadosValorizacion', 'IdEstado');
            $table->foreignId('IdUsuarioRegistro');
            $table->text('Observacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('FactValorizaciones');
    }
}
