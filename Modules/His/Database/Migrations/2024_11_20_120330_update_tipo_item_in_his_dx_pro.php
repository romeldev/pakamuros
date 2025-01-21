<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;


class UpdateTipoItemInHisDxPro extends Migration
{

    public function up()
    {
        DB::table('HisDiagnosticos')->where('TipoItem',null)->update(['TipoItem' => 'CX']);
        DB::table('HisProcedimientos')->where('TipoItem', null)->update(['TipoItem' => 'CP']);

    }

    public function down()
    {

    }
}
