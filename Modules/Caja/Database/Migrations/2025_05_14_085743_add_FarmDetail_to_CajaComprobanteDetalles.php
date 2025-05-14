<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFarmDetailToCajaComprobanteDetalles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('CajaComprobanteDetalles', function (Blueprint $table) {
            $table->date('FechaVencimiento')->nullable();
            $table->string('Lote')->nullable();
            $table->string('RegistroSanitario')->nullable();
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
            $table->dropColumn('FechaVencimiento');
            $table->dropColumn('Lote');
            $table->dropColumn('RegistroSanitario');
        });
    }
}
