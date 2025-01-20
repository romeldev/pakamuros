<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddColumIdSexoHisInTiposSerxo extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('TiposSexo', function (Blueprint $table) {
            $table->String('CodigoHis',1)->nullable();
        });

        DB::connection('sigh')->table('TiposSexo')->where('Descripcion','Masculino')->update(['CodigoHis' => 'M']);
        DB::connection('sigh')->table('TiposSexo')->where('Descripcion','Femenino')->update(['CodigoHis' => 'F']);
    }


    public function down()
    {
        Schema::connection('sigh')->table('TiposSexo', function (Blueprint $table) {
            $table->dropColumn('CodigoHis');
        });
    }
}
