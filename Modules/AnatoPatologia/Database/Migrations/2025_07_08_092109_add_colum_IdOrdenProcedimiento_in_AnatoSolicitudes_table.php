<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumIdOrdenProcedimientoInAnatoSolicitudesTable extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('AnatoSolicitudes', function (Blueprint $table) {
            $table->foreignId('IdOrdenProcedimiento')->index('idx_IdOrdenProcedimiento')->nullable();
            
        });
    }


    public function down()
    {
        Schema::connection('sigh')->table('AnatoSolicitudes', function (Blueprint $table) {
            $table->dropIndex('idx_IdOrdenProcedimiento');
            $table->dropColumn('IdOrdenProcedimiento');
        });
    }
}
