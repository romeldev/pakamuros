<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxRecetaCabeceraUltimaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_RecetaCabeceraUltima', function (Blueprint $table) {
            $table->id('id');
            $table->foreignId('IdReceta')->nullable();
            $table->foreignId('IdRecetaGeneral')->nullable();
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
        Schema::dropIFfExists('cqx_RecetaCabeceraUltima');
    }
}
