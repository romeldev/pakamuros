<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdTipoFinanciamientoToCajaComprobanteDetalles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('CajaComprobanteDetalles', function (Blueprint $table) {
            $table->unsignedInteger('IdTipoFinanciamiento')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('CajaComprobanteDetalles', function (Blueprint $table) {
            $table->dropColumn('IdTipoFinanciamiento');
        });
    }
}
