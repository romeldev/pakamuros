<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefReferenciasDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefReferenciasDiagnosticos', function (Blueprint $table) {
            $table->id('IdReferenciaDiagnostico');
            $table->foreignId('IdReferencia')->constrained('RefReferencias', 'IdReferencia')->onDelete('cascade');
            $table->string('Codigo');
            $table->foreignId('IdTipoDx')->constrained('RefTiposDx', 'IdTipoDx');
            $table->integer('NumeroDx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefReferenciasDiagnosticos');
    }
}
