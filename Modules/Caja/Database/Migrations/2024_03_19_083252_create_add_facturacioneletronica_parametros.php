<?php

use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Parametro;

class CreateAddFacturacioneletronicaParametros extends Migration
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
            'Codigo' => 'ENVIO_AUTOMATICO',
            'ValorTexto' => 'S',
            'Descripcion' => 'Envio automatico de comprobante de pago a facturador electronico, S: Si, N: No',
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
            'Codigo' => 'ENVIO_AUTOMATICO',
        ])->delete();
    }
}
