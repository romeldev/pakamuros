<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCo2SignosVitales extends Migration  
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_signos_vitales', function (Blueprint $table) {
          
            $table->decimal('Co2', 5, 2)->nullable(); // Presión Venosa Central
           
            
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
            $table->dropColumn('Co2');
           
        });
    }
}
