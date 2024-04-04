<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Parametro;

class AddConceptoInNIFParameter extends Migration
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
            'Codigo' => 'NIF_DISTRI_INVEN',
            'ValorTexto' => 0,
            'Descripcion' => 'Habilita conceptos de distribución e inventario en NIF',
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
            'Codigo' => 'NIF_DISTRI_INVEN',
        ])->delete();
    }
}
