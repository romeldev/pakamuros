<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoDetalleCitologiaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoDetalleCitologia', function (Blueprint $table) {
            $table->id('IdAnatoDetalleCitologia');
            $table->unsignedBigInteger('IdSolicitud')->nullable();
            $table->string('TiempoEnf')->nullable();
            $table->string('SintPrincipal')->nullable();
            $table->string('RelatoEnf')->nullable();

            $table->foreign('IdSolicitud')->references('IdSolicitud')->on('AnatoSolicitudes')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoDetalleCitologia');
    }
}
