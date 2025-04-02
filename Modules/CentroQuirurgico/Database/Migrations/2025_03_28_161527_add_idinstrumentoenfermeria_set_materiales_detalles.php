<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdinstrumentoenfermeriaSetMaterialesDetalles extends Migration  
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_SetMaterialesDetalles', function (Blueprint $table) {
          
            $table->foreignId('IdInstrumentoEnfermeria')->nullable();
            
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
            $table->dropColumn('IdInstrumentoEnfermeria');
        });
    }
}
