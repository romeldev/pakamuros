<?php

use Illuminate\Database\Migrations\Migration;
use App\SIGH\Models\Common\Parametro;

class AddParametroRenispress extends Migration
{

    public function up()
    {
        Parametro::insert([
            [ 'IdParametro'=>Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 1, 
                'Tipo' => 'DATOS_GENERALES', 
                'Codigo' => 'COD_RENIPRESS', 
                'ValorTexto' => '04210',
                'Descripcion' => 'Código RENIPRESS del establecimiento',
            ],
       ]);
    }


    public function down()
    {
        Parametro::where('Tipo','DATOS_GENERALES')->where('Codigo','COD_RENIPRESS')->delete();
    }
}
