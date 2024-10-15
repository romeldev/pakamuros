<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateResumenesAtencionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ResumenesAtenciones', function (Blueprint $table) {
            $table->id('IdResumen');
            $table->foreignId('IdAtencion');
            $table->integer('Estado');
            $table->text('Resumen');
            $table->uuid('Uuid')->nullable();
            $table->string('ResCodigo')->nullable();
            $table->text('ResData')->nullable();
            $table->datetime('FechaEnvio', 3)->nullable();
            $table->datetime('FechaRegistro', 3)->nullable();
            $table->datetime('FechaActualiza', 3)->nullable();
            $table->index('IdAtencion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ResumenesAtenciones');
    }
}
