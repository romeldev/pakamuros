<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdCuentaAtencionToSmConsentimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sm_Consentimientos', function (Blueprint $table) {
          
            $table->integer('idCuentaAtencion')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sm_Consentimientos', function (Blueprint $table) {
            $table->dropColumn('idCuentaAtencion');
        });
    }
}
