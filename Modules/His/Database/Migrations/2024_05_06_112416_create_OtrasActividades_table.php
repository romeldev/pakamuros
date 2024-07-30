<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOtrasActividadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('OtrasActividades', function (Blueprint $table) {
            $table->increments('Id');
            $table->unsignedBigInteger('IdAtencion');
            $table->unsignedBigInteger('IdProducto');
            $table->unsignedBigInteger('IdSubclasificacionDx');
            $table->unsignedBigInteger('IdHisLab')->nullable();
            $table->unsignedBigInteger('IdHisLab2')->nullable();
            $table->unsignedBigInteger('IdHisLab3')->nullable();
            $table->unsignedInteger('IdResponsable');
            $table->dateTime('FechaRegistro');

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
        Schema::dropIfExists('OtrasActividades');
    }
}
