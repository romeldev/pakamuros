<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateCqxSetMaterialesDetallesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_SetMaterialesDetalles', function (Blueprint $table) {
            $table->dropColumn('IdInstrumento');  
            $table->dropColumn('IdTipoInstrumento'); 

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_SetMaterialesDetalles', function (Blueprint $table) {
            $table->dropColumn('IdInstrumento'); 
            $table->dropColumn('IdTipoInstrumento'); 
        });
    }
}
