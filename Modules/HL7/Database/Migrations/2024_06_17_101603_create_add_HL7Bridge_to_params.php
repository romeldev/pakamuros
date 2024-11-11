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
        Parametro::where('Codigo', 'Host')->where('Tipo', 'HL7Bridge')->delete();
        Parametro::where('Codigo', 'SINCRONIZAR')->where('Tipo', 'Novarad')->delete();
        Parametro::where('Codigo', 'ORMHost')->where('Tipo', 'Novarad')->delete();
        Parametro::where('Codigo', 'ADTHost')->where('Tipo', 'Novarad')->delete();
    }

    private function data()
    {
        return [
            [
                'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 1,
                'Tipo' => 'HL7Bridge',
                'Codigo' => 'Host',
                'ValorTexto' => '172.16.100.65:21110',
                'Descripcion' => 'Dirección IP del servidor HL7',
            ],
            [
                'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 2,
                'Tipo' => 'Novarad',
                'Codigo' => 'SINCRONIZAR',
                'ValorTexto' => '0',
                'Descripcion' => 'Indica si se debe sincronizar con Novarad',
            ],
            [
                'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 3,
                'Tipo' => 'Novarad',
                'Codigo' => 'ORMHost',
                'ValorTexto' => '192.168.13.11:50072',
                'Descripcion' => 'Dirección IP del ORM servidor HL7',
            ],
            [
                'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 4,
                'Tipo' => 'Novarad',
                'Codigo' => 'ADTHost',
                'ValorTexto' => '192.168.13.11:50071',
                'Descripcion' => 'Dirección IP del ADT servidor HL7',
            ],
        ];
    }
}
