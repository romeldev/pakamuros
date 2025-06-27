<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEnfEscalaAtencionDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() //falta migrar este archivo
    {   if (!Schema::hasTable('EnfEscalaAtencionDetalle')) {
        Schema::create('EnfEscalaAtencionDetalle', function (Blueprint $table) {

            $table->id('IdEscalaAtencionDetalle'); //PK

            $table->unsignedBigInteger('IdEscalaAtencion')->nullable(); //FK belognTo EnfEscalaAtencion
            $table->unsignedBigInteger('IdSubescala')->nullable(); //FK belognTo EnfSubEscala
            $table->string('Comentario')->nullable();
            $table->decimal('Puntaje', 10, 2);

            $table->foreign('IdEscalaAtencion')->references('IdEscalaAtencion')->on('EnfEscalaAtencion')->onDelete('set null');
            $table->foreign('IdSubescala')->references('IdSubescala')->on('EnfSubEscala')->onDelete('set null');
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
        Schema::dropIfExists('EnfEscalaAtencionDetalle');
    }
}
