<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTotalPiezasSetMateriales extends Migration  
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_SetMateriales', function (Blueprint $table) {
          
            $table->string('TotalPiezas')->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_SetMateriales', function (Blueprint $table) {
            $table->dropColumn('TotalPiezas');
 
        });
    }
 


}
