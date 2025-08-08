<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFarmHojaDevolucionDetallesTable extends Migration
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
            $table->string('MovNumero');
            $table->string('MovTipo', 1);
            $table->string('DocumentoNumero');
            $table->unsignedInteger('IdTipoFinanciamiento');
            $table->unsignedInteger('IdFuenteFinanciamiento');
            $table->unsignedInteger('IdTipoSalidaBienInsumo');
            $table->unsignedInteger('IdProducto');
            $table->integer('Cantidad');
            $table->date('FechaVencimiento')->nullable();
            $table->string('RegistroSanitario', 50)->nullable();
            $table->string('Lote', 50)->nullable();
            $table->timestamps();

            $table->foreignId('IdMotivoDevolucion')->constrained('FarmMotivosDevoluciones', 'IdMotivoDevolucion');
            $table->foreign('IdTipoFinanciamiento')->references('IdTipoFinanciamiento')->on('TiposFinanciamiento');
            $table->foreign('IdFuenteFinanciamiento')->references('IdFuenteFinanciamiento')->on('FuentesFinanciamiento');
            $table->foreign('IdTipoSalidaBienInsumo')->references('idTipoSalidaBienInsumo')->on('farmTipoSalidaBienInsumo');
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
