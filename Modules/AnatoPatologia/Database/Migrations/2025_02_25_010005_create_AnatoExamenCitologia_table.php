<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoExamenCitologiaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoExamenCitologia', function (Blueprint $table) {
            $table->id('IdAnatoExamenCitologia');
            $table->unsignedBigInteger('IdAnatoDetalleCitologia')->nullable();
            $table->unsignedBigInteger('IdTipoExamen')->nullable();
            $table->string('Descripcion')->nullable();
            $table->string('Comentario')->nullable();

            $table->foreign('IdAnatoDetalleCitologia')->references('IdAnatoDetalleCitologia')->on('AnatoDetalleCitologia')->onDelete('set null');
            $table->foreign('IdTipoExamen')->references('IdTipoExamen')->on('AnatoTipoExamen')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoExamenCitologia');
    }
}
