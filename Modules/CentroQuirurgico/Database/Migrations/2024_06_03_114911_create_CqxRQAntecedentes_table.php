<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxRQAntecedentesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CqxRQAntecedentes', function (Blueprint $table) {
            $table->id('IdAntecedente');
            $table->foreignId('IdSeguimiento')->constrained('CqxRQSeguimientos','IdSeguimiento');
            $table->longText('Quirurgicos')->nullable();
            $table->longText('Alergicos')->nullable();
            $table->longText('Patologicos')->nullable();
            $table->longText('Obstetricos')->nullable();
            $table->longText('Familiares')->nullable();
            $table->longText('Otros')->nullable();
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
        Schema::dropIfExists('CqxRQAntecedentes');
    }
}
