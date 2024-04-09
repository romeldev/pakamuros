<?php

use App\Models\Facturacion\HGJFacturacionElectronicaControl;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Caja\Models\CajaDevoluciones;

class AddIdDevolucionToHGJFACTURACIONELECTRONICACONTROLTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('HGJ_FACTURACION_ELECTRONICA_CONTROL', function (Blueprint $table) {
            $table->unsignedBigInteger('IdDevolucion')->nullable()->after('IdComprobantePago');
        });

        $devoluciones = CajaDevoluciones::all();
        foreach ($devoluciones as $devolucion) {
            HGJFacturacionElectronicaControl::where('idComprobantePago', $devolucion->idComprobantePago)
                ->where('tipo_operacion', 2)
                ->update(['IdDevolucion' => $devolucion->idDevolucion]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('HGJ_FACTURACION_ELECTRONICA_CONTROL', function (Blueprint $table) {
            $table->dropColumn('IdDevolucion');
        });
    }
}
