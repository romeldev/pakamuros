<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePaquetesFuasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('paquetes_fuas', function (Blueprint $table) {
            $table->id('IdDetalle');
            $table->foreignId('IdPaquete')->constrained('paquetes', 'IdPaquete');
            $table->foreignId('IdFua')->constrained('fuas', 'IdFua');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('paquetes_fuas');
    }
}
