<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProControlesVariablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pro_controles_variables', function (Blueprint $table) {
            $table->id('IdDetalle');
            $table->foreignId('IdControl')->constrained('pro_controles', 'IdControl');
            $table->foreignId('IdVariable')->constrained('pro_variables', 'IdVariable');
            $table->text('Valor')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pro_controles_variables');
    }
}
