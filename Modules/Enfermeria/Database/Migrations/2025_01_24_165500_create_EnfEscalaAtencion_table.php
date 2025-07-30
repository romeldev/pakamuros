<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEnfEscalaAtencionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {   if (!Schema::hasTable('EnfEscalaAtencion')) {
        Schema::create('EnfEscalaAtencion', function (Blueprint $table) {

            $table->bigIncrements('IdEscalaAtencion'); //PK

            $table->unsignedBigInteger('IdAtencion');
            $table->unsignedBigInteger('IdEscala')->nullable();
            $table->integer('IdUsuario');
            $table->dateTime('FechaRegistro')->nullable();

            $table->foreign('IdEscala')->references('Id')->on('EnfEscala')->onDelete('set null');
        });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfEscalaAtencion');
    }
}
