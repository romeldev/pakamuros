<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColEstadoEnvioToFuasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->table('fuas', function (Blueprint $table) {
            if (!Schema::connection('sispro')->hasColumn('fuas', 'EstadoEnvio')) {
                $table->string('EstadoEnvio')->nullable();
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
        Schema::connection('sispro')->table('paquetes', function (Blueprint $table) {
            if (Schema::connection('sispro')->hasColumn('paquetes', 'EstadoEnvio')) {
                $table->dropColumn('EstadoEnvio');
            }
        });
    }
}
