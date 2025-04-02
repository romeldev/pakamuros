<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdprogramacionInstrumentofarmacia extends Migration  
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_InstrumentoEnfermeria', function (Blueprint $table) {
          
            $table->foreignId('IdProgramacion')->nullable();
          
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_InstrumentoEnfermeria', function (Blueprint $table) {
            $table->dropColumn('IdProgramacion');
 
        });
    }
}
