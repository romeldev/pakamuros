<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddIdBiopsiaPiezaToAnatoSolicitudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('AnatoSolicitudes', function (Blueprint $table) {
            $table->unsignedBigInteger('IdBiopsiaPieza')->nullable();
        });
    }

    public function down()
    {
        Schema::connection('sigh')->table('AnatoSolicitudes', function (Blueprint $table) {
            // Si agregaste una foreign key, primero elimínala
            // $table->dropForeign(['IdBiopsiaPieza']);

            $table->dropColumn('IdBiopsiaPieza');
        });
    }
}
