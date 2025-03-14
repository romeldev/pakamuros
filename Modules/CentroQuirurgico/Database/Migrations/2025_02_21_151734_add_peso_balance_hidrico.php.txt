<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPesoBalanceHidrico extends Migration  
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_BalanceHidrico', function (Blueprint $table) {
          
            $table->decimal('Peso',5,2);
            $table->decimal('Sc',5,2);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_BalanceHidrico', function (Blueprint $table) {
            $table->dropColumn('Peso');
            $table->dropColumn('Sc');
        });
    }
}
