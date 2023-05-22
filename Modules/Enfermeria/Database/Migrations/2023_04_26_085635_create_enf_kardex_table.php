<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_kardex', function (Blueprint $table) {
            $table->id('IdKardex');
            $table->foreignId('IdAtencion');
            $table->foreignId('IdEmpleado');
            $table->foreignId('IdServicio');
            $table->integer('Secuencia')->nullable();
            $table->datetime('FechaApertura')->nullable();
            $table->datetime('FechaCierre')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_kardex');
    }
}
