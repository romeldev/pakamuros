<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfNotasDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfNotasDiagnosticos', function (Blueprint $table) {
            $table->id('IdNotaDiagnostico');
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
        Schema::dropIfExists('EnfNotasDiagnosticos');
    }
}
