<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProVariablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pro_variables', function (Blueprint $table) {
            $table->id('IdVariable');
            $table->foreignId('IdPrograma')->constrained('pro_programas', 'IdPrograma');
            $table->string('grupo')->nullable();
            $table->string('nombre');
            $table->string('descripcion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pro_variables');
    }
}
