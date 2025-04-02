<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateCqxSignosVitalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_signos_vitales', function (Blueprint $table) {
            $table->dropColumn('IdTipoResíracion'); // 
            $table->foreignId('IdTipoRespiracion')->nullable();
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
            $table->dropColumn('IdTipoResíracion'); 
            $table->foreignId('IdTipoRespiracion')->nullable(); 
        });
    }
}
