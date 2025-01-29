<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEscalaCaidaCabeceraTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EscalaCaida', function (Blueprint $table) {
            $table->bigIncrements('IdEscalaCaida');
            $table->unsignedBigInteger('IdAtencion');
            $table->unsignedBigInteger('IdEscala')->nullable();
            $table->integer('IdUsuario');
            $table->dateTime('FechaRegistro')->nullable();
            $table->foreign('IdEscala')
            ->references('Id') // Apunta al campo Id de EnfEscala
            ->on('EnfEscala')
            ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EscalaCaida');
    }
}
