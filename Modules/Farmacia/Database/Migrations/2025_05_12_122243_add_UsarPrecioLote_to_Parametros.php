<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Parametro;

class AddUsarPrecioLoteToParametros extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Parametro::create([
            'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 1,
            'Tipo' => 'FARMACIA',
            'Codigo' => 'UsarPrecioLote',
            'ValorTexto' => 1,
            'Descripcion' => 'Usar Precio por Lote en distribuciones, ventas o preventas',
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
            'Tipo' => 'FARMACIA',
            'Codigo' => 'UsarPrecioLote',
        ])->delete();
    }
}
