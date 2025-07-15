<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\ListBarItem;

class AddNewListBarItems extends Migration
{

    public function up()
    {
        DB::connection('sigh')->table('ListBarItems')->insert([
            ['Texto' => 'Procedimiento Ambulatorio', 'Clave' => 'ProcAmbulatorio', 'IdListGrupo' => 100, 'Indice'=> ListBarItem::max('Indice') + 1],
        ]);
    }


    public function down()
    {
        DB::connection('sigh')->table('ListBarItems')->where('Clave','ProcAmbulatorio')->where('IdListGrupo',100)->delete();
    }
}
