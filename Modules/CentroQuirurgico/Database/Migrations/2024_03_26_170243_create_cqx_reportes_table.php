<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxReportesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_reportes', function (Blueprint $table) {
            $table->id('IdReporte');
            $table->foreignId('IdProgramacion')->nullable();
            $table->string('Tipo')->nullable();
            $table->json('Contenido')->nullable();
            $table->foreignId('IdUsuario')->nullable();
            $table->datetime('FechaCreacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_reportes');
    }
}
