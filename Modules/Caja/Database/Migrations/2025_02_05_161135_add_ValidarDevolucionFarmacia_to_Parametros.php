<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Parametro;

class AddValidarDevolucionFarmaciaToParametros extends Migration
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
            'Tipo' => 'NOTA_CREDITO',
            'Codigo' => 'ValidarDevolucionFarmacia',
            'ValorTexto' => '1',
            'Descripcion' => 'Validar devolución de farmacia en nota de crédito',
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
            'Tipo' => 'NOTA_CREDITO',
            'Codigo' => 'ValidarDevolucionFarmacia',
        ])->delete();
    }
}
