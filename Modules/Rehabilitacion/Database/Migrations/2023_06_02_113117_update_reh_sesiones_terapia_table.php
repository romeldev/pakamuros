<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRehSesionesTerapiaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('reh_sesiones_terapias', function (Blueprint $table) {
            $table->datetime('FechaEjecucion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('reh_sesiones_terapias', function (Blueprint $table) {
            $table->dropColumn('FechaEjecucion');
        });
    }
}
