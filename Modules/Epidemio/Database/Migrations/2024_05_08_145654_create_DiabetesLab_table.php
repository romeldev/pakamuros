<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDiabetesLabTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DiabetesLab', function (Blueprint $table) {
            $table->unsignedBigInteger('IdLab')->primary();
            $table->foreignId('IdSeguimiento')->constrained('DiabetesSeguimientos', 'IdSeguimiento');
            $table->string('Glicemia')->nullable();
            $table->string('GlicemiaPostPrandial')->nullable();
            $table->string('TTG')->nullable();
            $table->string('HemoGlicolisada')->nullable();
            $table->string('Microalbuminuria')->nullable();
            $table->string('Proteinuria')->nullable();
            $table->string('ColesterolLDL')->nullable();
            $table->string('ColesterolHDL')->nullable();
            $table->string('ColesterolTotal')->nullable();
            $table->string('Trigliceridos')->nullable();
            $table->string('CreatininaSerica')->nullable();
            $table->string('IdEstadoCaso',2)->constrained('DiabetesEstadosCasos', 'IdEstadoCaso');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('DiabetesLab');
    }
}
