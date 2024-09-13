<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxRQExamenesFisicoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CqxRQExamenesFisico', function (Blueprint $table) {
            $table->id('IdExamenFisico');
            $table->foreignId('IdSeguimiento')->constrained('CqxRQSeguimientos','IdSeguimiento');
            $table->longText('General')->nullable();
            $table->longText('Cardiovascular')->nullable();
            $table->longText('Neurologico')->nullable();
            $table->longText('Locomotor')->nullable();
            $table->longText('Respiratorio')->nullable();
            $table->longText('Abdomen')->nullable();
            $table->longText('Genitourinario')->nullable();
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
        Schema::dropIfExists('CqxRQExamenesFisico');
    }
}
