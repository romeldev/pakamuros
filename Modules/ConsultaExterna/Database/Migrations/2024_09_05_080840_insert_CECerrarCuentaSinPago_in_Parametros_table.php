<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Parametro;

class InsertCECerrarCuentaSinPagoInParametrosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $newId = Parametro::max('IdParametro') + 1;
        Parametro::create([
            'IdParametro' =>$newId,
            'Tipo' => 'CE_ATENCION',
            'Codigo' => 'CerrarSinPagoToken',
            'ValorTexto' => null,
            'Descripcion' => 'Token para cerrar cuentas que no tengan pago registrado',
            'Grupo' => 'CE - Cita',
        ]);
        Parametro::create([
            'IdParametro' =>$newId + 1,
            'Tipo' => 'CE_ATENCION',
            'Codigo' => 'CerrarSinPagoFuenteF',
            'ValorTexto' => "1",
            'Descripcion' => 'Fuente de financiamiento para cerrar cuentas que no tengan pago registrado',
            'Grupo' => 'CE - Cita',
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Parametro::where([
            'Tipo' => 'CE_ATENCION',
            'Codigo' => 'CerrarSinPagoToken',
        ])->delete();
        Parametro::where([
            'Tipo' => 'CE_ATENCION',
            'Codigo' => 'CerrarSinPagoFuenteF',
        ])->delete();
    }
}
