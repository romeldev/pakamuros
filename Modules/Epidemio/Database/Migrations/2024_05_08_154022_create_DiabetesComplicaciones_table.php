<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDiabetesComplicacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DiabetesComplicaciones', function (Blueprint $table) {
            $table->id('IdComplicacion');
            $table->foreignId('IdSeguimiento')->constrained('DiabetesSeguimientos', 'IdSeguimiento');
            $table->unsignedTinyInteger('Evaluado')->default(1);
            $table->boolean('Neuropatia')->nullable();
            $table->boolean('NoProliferativa')->nullable();
            $table->boolean('Proliferativa')->nullable();
            $table->boolean('SinAmputacion')->nullable();
            $table->boolean('ConAmputacion')->nullable();
            $table->boolean('Hipoglicemia')->nullable();
            $table->boolean('Nefropatia')->nullable();
            $table->boolean('EnfIsquemica')->nullable();
            $table->boolean('EnfCerebroVascular')->nullable();
            $table->boolean('EnfArterial')->nullable();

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
        Schema::dropIfExists('DiabetesComplicaciones');
    }
}
