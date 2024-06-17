<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Parametro;

class CreateAddHL7BridgeToParams extends Migration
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
            'Tipo' => 'LABORATORIO',
            'Codigo' => 'HL7BRIDGE',
            'ValorTexto' => '172.16.100.65:21110',
            'Descripcion' => 'Dirección IP del servidor HL7',
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
}
