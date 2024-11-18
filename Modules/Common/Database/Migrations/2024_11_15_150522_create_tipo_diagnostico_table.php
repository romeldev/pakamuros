<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoDiagnosticoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('TipoDiagnostico', function (Blueprint $table) {
            $table->id('IdTipoDiagnostico'); // Clave primaria
            $table->string('Descripcion', 255); // Descripción del diagnóstico
            $table->string('Codigo', 20)->unique(); // Código único para el diagnóstico
            $table->timestamps(); // Campos created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('TipoDiagnostico');
    }
}
