<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddErrorMsgToHGJFACTURACIONELECTRONICACONTROLTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('HGJ_FACTURACION_ELECTRONICA_CONTROL', function (Blueprint $table) {
            $table->longText('ErrorMsg')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('HGJ_FACTURACION_ELECTRONICA_CONTROL', function (Blueprint $table) {
            $table->dropColumn('ErrorMsg');
        });
    }
}
