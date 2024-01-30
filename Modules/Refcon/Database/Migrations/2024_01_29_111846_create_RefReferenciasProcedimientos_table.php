<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefReferenciasProcedimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefReferenciasProcedimientos', function (Blueprint $table) {
            $table->id('IdReferenciaProcedimientos');
            $table->foreignId('IdReferencia')->constrained('RefReferencias', 'IdReferencia')->onDelete('cascade');

            $table->string('Codigo');
            $table->string('Grupo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefReferenciasProcedimientos');
    }
}
