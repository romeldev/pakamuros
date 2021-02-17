<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFechaHoraValidacionExamenesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Examenes', function (Blueprint $table) {
            $table->date('FechaValidacion')->nullable();
            $table->time('HoraValidacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Examenes', function (Blueprint $table) {
            $table->dropColumn('FechaValidacion');
            $table->dropColumn('HoraValidacion');
        });
    }
}
