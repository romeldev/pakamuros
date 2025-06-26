<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;


class AddValorInDeposicionFnbValores extends Migration
{

    public function up()
    {
        DB::table('FbValores')->insert( ['IdFuncionBiologica'=> 4, 'IdFbCategoria'=> 2, 'Descripcion'=> 'Ausente'],);
    }

    public function down()
    {   
        DB::table('FbValores')->where('IdFuncionBiologica', 4)
                                ->where('IdFbCategoria',  2)
                                ->where('Descripcion', 'Ausente')
                                ->delete();
    }
}
