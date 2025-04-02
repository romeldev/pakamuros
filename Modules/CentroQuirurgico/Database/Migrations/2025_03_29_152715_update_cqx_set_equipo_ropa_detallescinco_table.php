<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateCqxSetEquipoRopaDetallescincoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_SetEquipoRopaDetalles', function (Blueprint $table) {
            $table->dropColumn('IdProcedencia'); // 
            $table->string('Procedencia')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_SetEquipoRopaDetalles', function (Blueprint $table) {
            $table->dropColumn('IdProcedencia'); 
            $table->string('Procedencia')->nullable(); 
        });
    }
}
