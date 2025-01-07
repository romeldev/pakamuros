<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdFactDocIdentToFarmPreVentaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('farmPreVenta', function (Blueprint $table) {
            $table->string('IdFactDocIdent', 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('farmPreVenta', function (Blueprint $table) {
            $table->dropColumn('IdFactDocIdent');
        });
    }
}
