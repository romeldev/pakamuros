<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumCelularInRefSolicitudesResponsables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('RefSolicitudesResponsables', function (Blueprint $table) {
            $table->string('Celular',10)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('RefSolicitudesResponsables', function (Blueprint $table) {
            $table->dropColumn('Celular');
        });
    }
}
