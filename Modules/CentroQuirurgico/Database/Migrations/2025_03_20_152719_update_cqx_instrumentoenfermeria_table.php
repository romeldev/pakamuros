<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateCqxInstrumentoenfermeriaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_InstrumentoEnfermeria', function (Blueprint $table) {
            $table->dropColumn('IdAtencion'); // 
          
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
            $table->dropColumn('IdAtencion'); 
        
        });
    }
}
