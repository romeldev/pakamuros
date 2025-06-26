<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEnfEscalaCampoDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {   if (!Schema::hasTable('EnfEscalaCampoDetalle')) {
        Schema::create('EnfEscalaCampoDetalle', function (Blueprint $table) {

            $table->id('IdEscalaCampoDetalle'); //PK

            $table->unsignedBigInteger('IdEscalaAtencionDetalle')->nullable(); //FK belognTo EscalaAtencionDetalle
            $table->unsignedBigInteger('IdCampo')->nullable(); //FK belognTo EnfCampoSubEscala
            $table->unsignedBigInteger('IdValorCampo')->nullable(); //FK belognTo EnfValorCampo

            $table->foreign('IdEscalaAtencionDetalle')->references('IdEscalaAtencionDetalle')->on('EnfEscalaAtencionDetalle')->onDelete('set null');
            $table->foreign('IdCampo')->references('IdCampo')->on('EnfCampoSubEscala')->onDelete('set null');
            $table->foreign('IdValorCampo')->references('IdValorCampo')->on('EnfValorCampo')->onDelete('set null');
        });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfEscalaCampoDetalle');
    }
}
