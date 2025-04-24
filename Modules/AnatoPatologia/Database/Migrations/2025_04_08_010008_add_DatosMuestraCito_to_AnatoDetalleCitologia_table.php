<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddDatosMuestraCitoToAnatoDetalleCitologiaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('AnatoDetalleCitologia', function (Blueprint $table) {
            $table->string('DatosMuestraCito')->nullable();
        });
    }

    public function down()
    {
        Schema::connection('sigh')->table('AnatoDetalleCitologia', function (Blueprint $table) {
            // Si agregaste una foreign key, primero elimínala
            // $table->dropForeign(['DatosMuestraCito']);

            $table->dropColumn('DatosMuestraCito');
        });
    }
}
