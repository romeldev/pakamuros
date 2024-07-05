<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFarmRegeneracionDetallesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('FarmRegeneracionDetalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('IdRegeneracion')->constrained('FarmRegeneraciones');
            $table->unsignedBigInteger('IdEmpleado');
            $table->unsignedInteger('IdProducto');
            $table->unsignedInteger('IdTipoSalidaBienInsumo');
            $table->bigInteger('Saldo')->nullable();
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
        Schema::dropIfExists('FarmRegeneracionDetalles');
    }
}
