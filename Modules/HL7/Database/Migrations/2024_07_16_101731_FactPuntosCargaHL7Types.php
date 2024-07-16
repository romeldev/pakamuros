<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Facturacion\Models\PuntoCargaHL7Type;

class FactPuntosCargaHL7Types extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('FactPuntosCargaHL7Types', function (Blueprint $table) {
            $table->string('IdHL7Type', 5);
            $table->primary('IdHL7Type');
            $table->integer('IdPuntoCarga');
            $table->string('Descripcion');
            $table->foreign('IdPuntoCarga')->references('IdPuntoCarga')->on('FactPuntosCarga');
        });
        PuntoCargaHL7Type::insert([
            ['IdPuntoCarga' => 21, 'IdHL7Type' => 'DX1', 'Descripcion' => 'GRUPO 01'],
            ['IdPuntoCarga' => 21, 'IdHL7Type' => 'DX2', 'Descripcion' => 'GRUPO 02'],
            ['IdPuntoCarga' => 21, 'IdHL7Type' => 'DX3', 'Descripcion' => 'GRUPO 03'],
            ['IdPuntoCarga' => 21, 'IdHL7Type' => 'DX4', 'Descripcion' => 'GRUPO 04'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('FactPuntosCargaHL7Types');
    }
}
