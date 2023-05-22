<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddServDestToHospSolicitudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hosp_solicitudes', function (Blueprint $table) {
            $table->unsignedInteger('serv_dest_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hosp_solicitudes', function (Blueprint $table) {
            $table->dropColumn('serv_dest_id');
        });
    }
}
