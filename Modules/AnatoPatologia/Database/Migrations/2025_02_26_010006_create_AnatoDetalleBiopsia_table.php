<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoDetalleBiopsiaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoDetalleBiopsia', function (Blueprint $table) {
            $table->id('IdAnatoDetalleBiopsia');
            $table->unsignedBigInteger('IdSolicitud')->nullable();
            $table->string('MotivoEstudio')->nullable();
            $table->string('DatosClinicos')->nullable();
            $table->string('DatosMuestra')->nullable();

            $table->foreign('IdSolicitud')->references('IdSolicitud')->on('AnatoSolicitudes')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoDetalleBiopsia');
    }
}
