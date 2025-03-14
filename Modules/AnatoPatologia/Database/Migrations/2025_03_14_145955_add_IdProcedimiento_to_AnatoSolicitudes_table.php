<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdProcedimientoToAnatoSolicitudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('AnatoSolicitudes', function (Blueprint $table) {
            $table->integer('IdProcedimiento')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('AnatoSolicitudes', function (Blueprint $table) {
            $table->dropColumn('IdProcedimiento');
        });
    }
}
