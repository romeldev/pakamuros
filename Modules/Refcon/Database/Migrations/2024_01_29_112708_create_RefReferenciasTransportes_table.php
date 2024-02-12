<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefReferenciasTransportesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefReferenciasTransportes', function (Blueprint $table) {
            $table->id('IdReferenciaTransporte');
            $table->foreignId('IdReferencia')->constrained('RefReferencias', 'IdReferencia')->onDelete('cascade');
            $table->foreignId('IdTipoTransporte')->constrained('RefTiposTransporte', 'IdTipoTransporte');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefReferenciasTransportes');
    }
}
