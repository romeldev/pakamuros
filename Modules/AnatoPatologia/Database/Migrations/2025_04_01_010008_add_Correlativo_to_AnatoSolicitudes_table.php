<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddCorrelativoToAnatoSolicitudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('AnatoSolicitudes', function (Blueprint $table) {
            $table->string('Correlativo')->nullable();
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoSolicitudes');
    }
}
