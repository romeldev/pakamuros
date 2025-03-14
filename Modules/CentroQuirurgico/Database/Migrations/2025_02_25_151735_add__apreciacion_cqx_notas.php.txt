<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApreciacionCqxNotas extends Migration  
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_Notas', function (Blueprint $table) {
            $table->string('Apreciacion')->nullable();
            $table->string('PlanPreanestesica')->nullable();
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
            $table->dropColumn('Apreciacion');
            $table->dropColumn('PlanPreanestesica');
           
        });
    }
}
