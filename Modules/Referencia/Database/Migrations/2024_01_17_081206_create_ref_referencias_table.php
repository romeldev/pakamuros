<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefReferenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_referencias', function (Blueprint $table) {
            $table->id('IdReferencia');
            $table->foreign('IdAtencion');
            $table->foreign('IdMedico');
            $table->foreign('IdTipoReferencia');
            $table->string('Numero')->nullable();
            $table->string('IdEstablecimiento')->nullable();
            $table->string('Observacion')->nullable();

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
        Schema::dropIfExists('ref_referencias');
    }
}
