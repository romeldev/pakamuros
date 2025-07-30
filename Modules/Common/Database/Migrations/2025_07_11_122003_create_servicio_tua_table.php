<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateServicioTuaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ServicioTua', function (Blueprint $table) {

            $table->id('IdServicio'); 
            $table->string('Nombre', 300);
            $table->unsignedBigInteger('IdAgrupacionServicio')->nullable(); // BIGINT UNSIGNED NOT NULL
            $table->time('Hora')->nullable(); // Valores nulos
            $table->timestamps();

            $table->foreign('IdAgrupacionServicio')
                ->references('IdAgrupacion')
                ->on('AgrupacionServicio')
                ->onDelete('set null'); // Relación con AgrupacionServicio
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ServicioTua');
    }
}
