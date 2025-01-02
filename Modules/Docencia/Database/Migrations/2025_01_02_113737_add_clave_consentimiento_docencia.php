<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddClaveConsentimientoDocencia extends Migration
{

    public function up()
    {
        DB::connection('sigh')->table('ListBarItems')->insert([
            'Texto' => 'Consentimiento',
            'Clave' => 'ConsentimientoDC',
            'IdListGrupo' => 2016,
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
