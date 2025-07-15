<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumIdOrdenProcedimientoInRecetaCabeceraTable extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            $table->foreignId('IdOrdenProcedimiento')->nullable()->index('idx_IdOrdenProcedimiento');
        });
    }


    public function down()
    {
        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            $table->dropIndex('idx_IdOrdenProcedimiento');
            $table->dropColumn('IdOrdenProcedimiento');
        });
    }
}
