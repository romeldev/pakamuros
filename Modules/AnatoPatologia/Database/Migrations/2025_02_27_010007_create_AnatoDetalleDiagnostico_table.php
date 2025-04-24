<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoDetalleDiagnosticoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoDetalleDiagnostico', function (Blueprint $table) {
            $table->id('IdAnatoDetalleDiagnostico');
            $table->unsignedBigInteger('IdAnatoDetalleBiopsia')->nullable();
            $table->integer('IdDiagnostico')->nullable();
            $table->string('Descripcion')->nullable();
            $table->string('Codigo')->nullable();
            $table->string('Tipo')->nullable();

            $table->foreign('IdAnatoDetalleBiopsia')->references('IdAnatoDetalleBiopsia')->on('AnatoDetalleBiopsia')->onDelete('set null');
            // $table->foreign('IdDiagnostico')->references('IdDiagnostico')->on('Diagnosticos')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoDetalleDiagnostico');
    }
}
