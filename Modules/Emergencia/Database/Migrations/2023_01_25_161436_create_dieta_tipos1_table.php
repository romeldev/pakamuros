<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDietaTipos1Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dieta_tipos1', function (Blueprint $table) {
            $table->id('IdDietaTipo1');
            $table->string('Descripcion');
            $table->foreignId('IdDietaConsistencia')->constrained('dieta_consistencias', 'IdDietaConsistencia');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dieta_tipos1');
    }
}
