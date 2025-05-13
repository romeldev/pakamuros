<?php

use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Parametro;

class AddParametroPasswordRefcon extends Migration
{

    public function up()
    {
        Parametro::insert([
            [ 'IdParametro'=>Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 1, 
                'Tipo' => 'REFCON', 
                'Codigo' => 'PASSWORD', 
                'ValorTexto' => 'demo@2025@'
            ],
       ]);
    }


    public function down()
    {
        Parametro::where('Tipo','REFCON')->where('Codigo','PASSWORD')->delete();
    }
}
