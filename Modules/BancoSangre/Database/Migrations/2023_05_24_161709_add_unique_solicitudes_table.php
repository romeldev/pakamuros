<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddUniqueSolicitudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bs_solicitudes', function (Blueprint $table) {
            $table->integer('codigoPostulante')->unique()->change();
            // $table->integer('codigoDonante')->unique()->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bs_solicitudes', function (Blueprint $table) {
            //remove unique
            $table->dropUnique('bs_solicitudes_codigopostulante_unique');
            // $table->dropUnique('bs_solicitudes_codigodonante_unique');
        });
    }
}
