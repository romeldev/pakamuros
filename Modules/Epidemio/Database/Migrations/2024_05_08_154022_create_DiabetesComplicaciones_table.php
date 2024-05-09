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
            $table->unsignedBigInteger('IdComplicacion')->primary();
            $table->foreignId('IdSeguimiento')->constrained('DiabetesSeguimientos', 'IdSeguimiento');
            $table->unsignedTinyInteger('Evaluado')->default(1);
            $table->boolean('Neuropatia')->default(false);
            $table->boolean('NoProliferativa')->default(false);
            $table->boolean('Proliferativa')->default(false);
            $table->boolean('SinAmputacion')->default(false);
            $table->boolean('ConAmputacion')->default(false);
            $table->boolean('Hipoglicemia')->default(false);
            $table->boolean('Nefropatia')->default(false);
            $table->boolean('EnfIsquemica')->default(false);
            $table->boolean('EnfCerebroVascular')->default(false);
            $table->boolean('EnfArterial')->default(false);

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
