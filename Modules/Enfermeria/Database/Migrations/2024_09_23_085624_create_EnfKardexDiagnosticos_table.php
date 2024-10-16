<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexDiagnosticos', function (Blueprint $table) {
            $table->foreignId('IdKardex')->references('IdKardex')->on('EnfKardex');
            $table->unsignedInteger('IdDiagnostico');
            $table->dateTime('FechaRegistro')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfKardexDiagnosticos');
    }
}
