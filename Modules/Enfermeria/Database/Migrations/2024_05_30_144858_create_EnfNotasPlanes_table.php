<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfNotasPlanesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfNotasPlanes', function (Blueprint $table) {
            $table->id('IdNotaPlan');
            $table->foreignId('IdNota')->constrained('EnfNotas', 'IdNota')->onDelete('cascade');
            $table->datetime('FechaRegistro');
            $table->text('Descripcion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfNotasPlanes');
    }
}
