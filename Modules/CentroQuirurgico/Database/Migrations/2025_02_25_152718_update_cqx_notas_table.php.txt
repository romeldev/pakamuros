<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateCqxNotasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_Notas', function (Blueprint $table) {
            $table->dropColumn('SecEstancia'); // 
            $table->dropColumn('IdEstanciaHospitalaria'); // 
            $table->dropColumn('Observacion'); // 
            $table->dropColumn('IdSignoVital'); // 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_Notas', function (Blueprint $table) {
            $table->dropColumn('SecEstancia'); 
            $table->dropColumn('IdEstanciaHospitalaria'); 
            $table->dropColumn('Observacion'); 
            $table->dropColumn('IdSignoVital'); 
        });
    }
}
