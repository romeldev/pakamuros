<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFarmRegeneracionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('FarmRegeneraciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('IdAlmacen');
            $table->unsignedBigInteger('IdEmpleado');
            $table->unsignedInteger('IdProducto')->nullable();
            $table->boolean('Procesando')->default(true);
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
        Schema::dropIfExists('FarmRegeneraciones');
    }
}
