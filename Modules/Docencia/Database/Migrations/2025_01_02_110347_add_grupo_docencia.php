<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\ListBarGrupo;

class AddGrupoDocencia extends Migration
{

    public function up()
    {   
        $id = DB::connection('sigh')->table('ListBarGrupos')->insert([
            'IdListGrupo' => ListBarGrupo::max('IdListGrupo') + 1,
            'Texto' => 'Docencia',
            'Clave' => 'DC',
            'Indice' => ListBarGrupo::max('Indice') + 1,
        ]);

    }

    public function down()
    {
        DB::connection('sigh')->table('ListBarGrupos')->where('Texto','Docencia')
                                    ->where('Clave','DC')
                                    ->delete();
    }                               

}
