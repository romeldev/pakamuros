<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRecetaCabeceraTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('RecetaCabecera', 'IdAtencion') ){
                $table->integer('IdAtencion')->nullable();
            }
            if( !Schema::connection('sigh')->hasColumn('RecetaCabecera', 'SecuenciaEstancia') ){
                $table->integer('SecuenciaEstancia')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            $table->dropColumn('IdAtencion');
            $table->dropColumn('SecuenciaEstancia');
        });
    }
}
