<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPagoHistoriaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('HistoriasClinicas', function (Blueprint $table) {
            $table->dateTime('FechaPago')->nullable();
            //$table->string('Observacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('HistoriasClinicas', function (Blueprint $table) {
            $table->dropColumn('FechaPago');
            //$table->dropColumn('Observacion');
        });
    }
}
