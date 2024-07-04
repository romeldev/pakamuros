<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColFechaReferenciaToAtencionesDatosAdicionales extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('AtencionesDatosAdicionales', function (Blueprint $table) {
            $table->datetime('FechaReferencia')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('AtencionesDatosAdicionales', function (Blueprint $table) {
            $table->dropColumn('FechaReferencia');
        });
    }
}
