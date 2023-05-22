<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLogTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Log', function (Blueprint $table) {
            $table->bigIncrements("IdLog");
            $table->string('Accion')->nullable();
            $table->string('Tabla')->nullable();
            $table->string('IdReferencia')->nullable();
            $table->bigInteger('IdEmpleado')->nullable();
            $table->text('Detalle')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Log');
    }
}
