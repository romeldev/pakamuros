<?php

use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Parametro;

class AddParametroResponsableEstablecimientoReferencia extends Migration
{
    
    public function up()
    {
        Parametro::insert([
            [ 'IdParametro'=>Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 1, 
                'Tipo' => 'REFCON', 
                'Codigo' => 'RESPONSABLE_ESTAB_REF', 
                'ValorTexto' => '46686932',
                'Descripcion' => 'Númnero de documento del Empleado'
            ],
       ]);
    }


    public function down()
    {
        Parametro::where('Tipo','REFCON')->where('Codigo','RESPONSABLE_ESTAB_REF')->delete();
    }
}
