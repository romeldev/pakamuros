<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdmisionProcedimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('AdmisionProcedimientos', function (Blueprint $table) {
            $table->increments('Id');
            $table->unsignedBigInteger('IdAtencion');
            $table->unsignedBigInteger('IdProducto');
            $table->integer('IdDiagnostico');
            $table->integer('CantidadSolicitada');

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
        Schema::dropIfExists('AdmisionProcedimientos');
    }
}
