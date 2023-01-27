<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDietaTipos2Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dieta_tipos2', function (Blueprint $table) {
            $table->id('IdDietaTipo2');
            $table->string('Descripcion');
            $table->foreignId('IdDietaTipo1')->constrained('dieta_tipos1', 'IdDietaTipo1');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dieta_tipos2');
    }
}
