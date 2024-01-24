<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefProfesionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefProfesiones', function (Blueprint $table) {
            $table->string('IdProfesion');
            $table->string('Descripcion');
            $table->string('IdColegio')->nullable();

            $table->primary('IdProfesion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefProfesiones');
    }
}
