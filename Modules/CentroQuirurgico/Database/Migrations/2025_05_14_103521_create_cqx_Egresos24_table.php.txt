<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxEgresos24Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_Egresos24', function (Blueprint $table) {
            $table->id('IdEgreso');
            $table->foreignId('IdAtencion');
            $table->foreignId('IdEstancia')->nullable();
            $table->foreignId('SecEstancia')->nullable();
            $table->foreignId('IdResponsable')->nullable();
            $table->datetime('FechaRegistro')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfEgresos24');
    }
}
