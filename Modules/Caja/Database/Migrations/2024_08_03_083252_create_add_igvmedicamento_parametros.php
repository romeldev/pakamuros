<?php

use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Parametro;

class CreateAddIgvmedicamentoParametros extends Migration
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
            'Tipo' => 'FACTURACION',
            'Codigo' => 'IGV_MEDICAMENTO',
            'ValorTexto' => '0',
            'Descripcion' => 'IGV para medicamentos',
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
            'Tipo' => 'FACTURACION',
            'Codigo' => 'IGVMEDICAMENTO',
        ])->delete();
    }
}
