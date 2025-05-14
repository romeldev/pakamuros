<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddChangePesoBalanceHidrico extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('EnfBalanceHidrico', function (Blueprint $table) {
          
            $table->decimal('Peso',5,2)->change();
            $table->decimal('Sc',5,2)->change();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('EnfBalanceHidrico', function (Blueprint $table) {
            $table->integer('Peso')->change();
            $table->integer('Sc')->change();
        });
    }
}
