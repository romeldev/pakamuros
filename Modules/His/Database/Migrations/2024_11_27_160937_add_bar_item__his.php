<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddBarItemHis extends Migration
{

    public function up()
    {
        DB::connection('sigh')->table('ListBarItems')->insert([
            ['Texto' => 'Auditor His', 'Clave' => 'HisAuditor', 'IdListGrupo' => 2001, 'Indice'=> 7],
            ['Texto' => 'Enviar a HISMINSA', 'Clave' => 'HisEnviar', 'IdListGrupo' => 2001, 'Indice'=> 8],
        ]);
    }


    public function down()
    {
        DB::connection('sigh')->table('ListBarItems')->where('Clave','HisAuditor')->where('IdListGrupo',2001)->delete();
        DB::connection('sigh')->table('ListBarItems')->where('Clave','HisEnviar')->where('IdListGrupo',2001)->delete();
    }
}
