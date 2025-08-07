<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateIdTipoRecetaAtencionIntoRecetaCabeceraTable extends Migration
{

    public function up()
    {
        DB::connection('sigh')->table('RecetaCabecera')->where('RecetaInterna','1')->update(['IdTipoRecetaAtencion' => 3]);
        DB::connection('sigh')->table('RecetaCabecera')->where('IdPuntoCarga',5)->whereNull('IdTipoRecetaAtencion')->update(['IdTipoRecetaAtencion' => 2]);
    }


    public function down()
    {
        
    }
}
