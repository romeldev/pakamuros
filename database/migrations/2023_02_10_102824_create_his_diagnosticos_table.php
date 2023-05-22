<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHisDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('his_diagnosticos', function (Blueprint $table) {
            $table->id();

            $table->string('Codigo')->nullable();
            $table->integer('EdadMinDias')->nullable();
            $table->integer('EdadMaxDias')->nullable();
            $table->integer('IdTipoSexo')->nullable();

            $table->string('descgenero')->nullable();
            $table->string('fgcronico')->nullable();
            $table->string('descciex')->nullable();
            $table->string('minedad')->nullable();
            $table->string('maxedad')->nullable();
            $table->string('idsexo')->nullable();
            $table->string('lab5')->nullable();
            $table->string('clase1')->nullable();
            $table->string('idciex')->nullable();
            $table->string('fgciex')->nullable();
            $table->string('lab3')->nullable();
            $table->string('lab4')->nullable();
            $table->string('lab1')->nullable();
            $table->string('fgtipdiag')->nullable();
            $table->string('lab2')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('his_diagnosticos');
    }
}
