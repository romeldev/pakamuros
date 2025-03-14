<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxRecetasGeneralTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_RecetasGeneral', function (Blueprint $table) {
            $table->id('IdRecetaGeneral');
            $table->foreignId('IdAtencion')->nullable();
            $table->dateTime('FechaRegistro')->nullable();
            

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIFfExists('cqx_RecetasGeneral');
    }
}
