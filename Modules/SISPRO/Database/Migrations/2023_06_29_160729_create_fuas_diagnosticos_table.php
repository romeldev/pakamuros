<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuasDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('fuas_diagnosticos', function (Blueprint $table) {
            $table->foreignId('IdFua')->constrained('fuas', 'IdFua');
            $table->string('CodigoDx');
            $table->integer('NumeroDx')->nullable();
            $table->string('TipoIE');
            $table->string('TipoDPR');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('fuas_diagnosticos');
    }
}
