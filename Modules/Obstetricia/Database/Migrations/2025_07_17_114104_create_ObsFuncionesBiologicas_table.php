<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsFuncionesBiologicasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsFuncionesBiologicas', function (Blueprint $table) {
            $table->id('IdFuncionesBiologicas');
            $table->foreignId('IdAnamnesis')->nullable();
            $table->string('Apetito')->nullable();
            $table->string('Sed')->nullable();
            $table->string('Sueño')->nullable();
            $table->string('Orina')->nullable();
            $table->string('Deposiciones')->nullable();
            $table->string('PesoFetal')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsFuncionesBiologicas');
    }
}
