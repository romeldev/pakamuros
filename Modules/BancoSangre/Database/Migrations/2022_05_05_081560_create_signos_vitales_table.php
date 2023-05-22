<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSignosVitalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_signos_vitales', function (Blueprint $table) {
            $table->id();
            $table->string('signoVital',150)->unique();
            $table->string('abreviatura',7)->unique();
            $table->integer('nValores');
            $table->string('unidadPresValor',15);
            $table->boolean('estado')->default(true);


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
        Schema::dropIfExists('bs_signos_vitales');
    }
}
