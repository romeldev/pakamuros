<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFacturacionCatalogoPaquetesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('FacturacionCatalogoPaquetes', function (Blueprint $table) {

            $table->foreignId('idFactPaquete')->constrained('FactCatalogoPaquete');
            $table->foreignId('idPuntoCarga');
            $table->foreignId('idProducto');

            $table->integer('Cantidad');
            $table->string('Descripcion');

            $table->decimal('Precio', 8, 2);
            $table->decimal('Importe', 8, 2);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('FacturacionCatalogoPaquetes');
    }
}
