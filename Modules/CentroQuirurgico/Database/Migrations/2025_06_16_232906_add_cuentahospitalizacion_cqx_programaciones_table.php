<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCuentahospitalizacionCqxProgramacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_programaciones', function (Blueprint $table) {

             $table->foreignId('IdCuentaHospitalizacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_programaciones', function (Blueprint $table) {
            $table->dropColumn('IdCuentaHospitalizacion');

        });
    }
}
