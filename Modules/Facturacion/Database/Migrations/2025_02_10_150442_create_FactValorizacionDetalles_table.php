<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFactValorizacionDetallesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('FactValorizacionDetalles', function (Blueprint $table) {
            $table->id('IdDetalle');
            $table->foreignId('IdValorizacion')
                ->constrained('FactValorizaciones', 'IdValorizacion')
                ->onDelete('cascade');
            $table->datetime('Fecha');
            $table->foreignId('IdFinanciamiento');
            $table->string('TipoProducto');
            $table->foreignId('IdProducto');
            $table->decimal('Precio');
            $table->integer('CantidadSolicitada');
            $table->integer('CantidadDespachada');
            $table->decimal('TotalSolicitado');
            $table->decimal('TotalDespachado');
            $table->foreignId('IdDiagnostico')->nullable();
            $table->boolean('EsManual')->default(false);
            $table->boolean('Excluir')->default(false);
            $table->string('Descripcion')->nullable();
            $table->text('Observacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('FactValorizacionDetalles');
    }
}
