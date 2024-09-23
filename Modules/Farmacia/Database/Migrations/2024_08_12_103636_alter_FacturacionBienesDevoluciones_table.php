<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterFacturacionBienesDevolucionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('FacturacionBienesDevoluciones', function (Blueprint $table) {
            $table->integer('IdTipoSalidaBienInsumo')->nullable();
            $table->string('Lote')->nullable();
            $table->dateTime('FechaVencimiento')->nullable();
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
        Schema::connection('sigh')->table('FacturacionBienesDevoluciones', function (Blueprint $table) {
            $table->dropColumn('IdTipoSalidaBienInsumo');
            $table->dropColumn('Lote');
            $table->dropColumn('FechaVencimiento');
            $table->dropColumn('RegistroSanitario');
        });
    }
}
