<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFarmDevolucionDetallesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('FarmHojaDevolucionDetalles', function (Blueprint $table) {
            $table->id('IdDevolucionDetalle');
            $table->foreignId('IdDevolucion')->constrained('FarmHojaDevoluciones', 'IdDevolucion');
            $table->unsignedInteger('IdProducto');
            $table->integer('Cantidad');
            $table->date('FechaVencimiento')->nullable();
            $table->string('RegistroSanitario', 50)->nullable();
            $table->string('Lote', 50)->nullable();
            $table->foreignId('IdMotivoDevolucion')->constrained('FarmMotivosDevoluciones', 'IdMotivoDevolucion');

            $table->timestamps();

            $table->foreign('IdProducto')->references('IdProducto')->on('FactCatalogoBienesInsumos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('FarmHojaDevolucionDetalles');
    }
}
