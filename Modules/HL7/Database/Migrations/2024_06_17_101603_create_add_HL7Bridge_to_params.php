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
        Parametro::insert($this->data());
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Parametro::where('Codigo', 'HL7BRIDGE')->where('Tipo', 'LABORATORIO')->delete();
        Parametro::where('Codigo', 'HL7ORM')->where('Tipo', 'LABORATORIO')->delete();
        Parametro::where('Codigo', 'HL7ADT')->where('Tipo', 'LABORATORIO')->delete();
    }

    private function data()
    {
        return [
            [
                'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 1,
                'Tipo' => 'LABORATORIO',
                'Codigo' => 'HL7BRIDGE',
                'ValorTexto' => '172.16.100.65:21110',
                'Descripcion' => 'Dirección IP del servidor HL7',
            ],
            [
                'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 2,
                'Tipo' => 'LABORATORIO',
                'Codigo' => 'HL7ORM',
                'ValorTexto' => '192.168.13.11:50072',
                'Descripcion' => 'Dirección IP del ORM servidor HL7',
            ],
            [
                'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 3,
                'Tipo' => 'LABORATORIO',
                'Codigo' => 'HL7ADT',
                'ValorTexto' => '192.168.13.11:50071',
                'Descripcion' => 'Dirección IP del ADT servidor HL7',
            ],
        ];
    }
}
