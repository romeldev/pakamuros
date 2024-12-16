<?php

use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Parametro;

class AddParametroRecibirPacienteCuandoNoEsPersonalDeSaludEmergencia extends Migration
{

    public function up()
    {   
        $lastParam = Parametro::orderBy('IdParametro', 'desc')->first();

        Parametro::create([
            'IdParametro'   => $lastParam? $lastParam->IdParametro + 1: 1,
            'Tipo'          => 'EMER_HOSPI',
            'Codigo'        => 'RECIBIR_PACIENTE',
            'ValorTexto'    => '0',
            'Descripcion'   => 'Habilitar formulario para selecccionar personal de la salud que recibe paciente - emergencia', 
        ]);
    }


    public function down()
    {
        Parametro::where('Tipo','EMER_HOSPI')
                    ->where('Codigo','RECIBIR_PACIENTE')
                    ->first()
                    ->delete();
    }
}
