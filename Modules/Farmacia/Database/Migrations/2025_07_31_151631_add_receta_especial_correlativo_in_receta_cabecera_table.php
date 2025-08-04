<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddRecetaEspecialCorrelativoInRecetaCabeceraTable extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            $table->string('RecetaEspecialCorrelativo', 20)->nullable();
        });
        
        DB::connection('sigh')->statement("
            CREATE UNIQUE INDEX receta_especial_correlativo_unique 
            ON RecetaCabecera (RecetaEspecialCorrelativo) 
            WHERE RecetaEspecialCorrelativo IS NOT NULL
        ");
    }


    public function down()
    {

        DB::connection('sigh')->statement("
            DROP INDEX receta_especial_correlativo_unique ON RecetaCabecera
        ");

        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            $table->dropColumn('RecetaEspecialCorrelativo');
        });
    }
}
