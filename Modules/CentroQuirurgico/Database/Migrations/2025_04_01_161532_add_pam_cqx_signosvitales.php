<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPamCqxSignosvitales extends Migration  
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_signos_vitales', function (Blueprint $table) {
            $table->decimal('Pam',5,2)->nullable(); // Nivel de CO2

            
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
            $table->dropColumn('Pam');
        });
    }
}
