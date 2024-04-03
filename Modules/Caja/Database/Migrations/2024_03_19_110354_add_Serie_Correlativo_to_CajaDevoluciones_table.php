<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Caja\Models\CajaDevoluciones;

class AddSerieCorrelativoToCajaDevolucionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('CajaDevoluciones', function (Blueprint $table) {
            $table->string('Serie', 4)->nullable()->after('IdCajaDevolucion');
            $table->integer('Correlativo')->nullable()->after('Serie');
            $table->unique('notaCreditoNumero');
        });
        $devoluciones = CajaDevoluciones::all();
        foreach ($devoluciones as $devolucion) {
            $parts = explode('-', $devolucion->notaCreditoNumero);
            $devolucion->Serie = $parts[0];
            $devolucion->Correlativo = $parts[1];
            $devolucion->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('CajaDevoluciones', function (Blueprint $table) {
            $table->dropColumn('Serie');
            $table->dropColumn('Correlativo');
            $table->dropUnique('notaCreditoNumero');
        });
    }
}
