<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEstanciaCqxNotas extends Migration  
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_Notas', function (Blueprint $table) {
            $table->foreignId('IdEstanciaHospitalaria');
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
            $table->dropColumn('IdEstanciaHospitalaria');
           
        });
    }
}
