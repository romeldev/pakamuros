<?php

use App\SIGH\Models\Common\Parametro;
use Illuminate\Database\Migrations\Migration;

class AddParametroReprogramacion extends Migration
{

    public function up()
    {
        $lastParam = Parametro::orderBy('IdParametro', 'desc')->first();

        Parametro::create([
            'IdParametro'   => $lastParam? $lastParam->IdParametro + 1: 1,
            'Tipo'          => 'PROGRAMACION',
            'Codigo'        => 'PERIODO_REPROGRAMAR',
            'ValorTexto'    => '60',
            'Descripcion'   => 'Periodo de tiempo para reprogramar', 
        ]);
    }


    public function down()
    {
        Parametro::where('Tipo','PROGRAMACION')
                    ->where('Codigo','PERIODO_REPROGRAMAR')
                    ->first()
                    ->delete();
    }
}
