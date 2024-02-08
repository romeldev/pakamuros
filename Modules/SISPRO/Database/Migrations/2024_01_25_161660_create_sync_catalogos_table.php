<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSyncCatalogosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('sync_catalogos', function (Blueprint $table) {
            $table->id('IdSyncCatalogo');
            $table->string('Nombre');
            $table->datetime('FechaActualizacion');
            $table->datetime('FechaConsulta');
            $table->datetime('FechaSincronizacion')->nullable();
            $table->text('Payload')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('sync_catalogos');
    }
}
