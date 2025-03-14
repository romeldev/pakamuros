<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEnprocesoSignosVitales extends Migration  
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_signos_vitales', function (Blueprint $table) {
            $table->boolean('EnProceso')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_signos_vitales', function (Blueprint $table) {
            $table->dropColumn('EnProceso');
           
        });
    }
}
