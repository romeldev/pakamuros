<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableModificarCampo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('atencionesCE', function (Blueprint $table) {
            //
            $table->bit('CondicionMaterna')->nullable()->change();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('atencionesCE', function (Blueprint $table) {
            //
            $table->dropColumn('CondicionMaterna');
        });
    }
}
