<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\BarGrupo;

class AddClaveConsentimientoDocencia extends Migration
{

    public function up()
    {   
        $grupo = BarGrupo::where('Texto','Docencia')->where('Clave','DC')->first();
        DB::connection('sigh')->table('ListBarItems')->insert([
            'Texto' => 'Consentimiento',
            'Clave' => 'ConsentimientoDC',
            'IdListGrupo' => $grupo->IdListGrupo,
            'Indice' => 1
        ]);
    }


    public function down()
    {
        DB::connection('sigh')->table('ListBarItems')->where('Texto', 'Consentimiento')
                                ->where('Clave', 'ConsentimientoDC')
                                ->delete();
    }
}
