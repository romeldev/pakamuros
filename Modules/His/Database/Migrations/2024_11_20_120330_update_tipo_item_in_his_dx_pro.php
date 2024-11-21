<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;


class UpdateTipoItemInHisDxPro extends Migration
{

    public function up()
    {
        DB::table('HisDiagnosticos')->update(['TipoItem' => 'CX']);
        DB::table('HisProcedimientos')->update(['TipoItem' => 'CP']);

    }

    public function down()
    {

    }
}
