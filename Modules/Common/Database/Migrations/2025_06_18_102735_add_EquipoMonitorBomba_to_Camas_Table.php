<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddEquipoMonitorBombaToCamasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('camas', function (Blueprint $table) {
            $table->boolean('EquipoMulti')->nullable();
            $table->boolean('MonitorFetal')->nullable();
            $table->boolean('BombaInfusion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('camas', function (Blueprint $table) {
            $table->dropColumn('EquipoMulti');
            $table->dropColumn('MonitorFetal');
            $table->dropColumn('BombaInfusion');
        });
    }
}
