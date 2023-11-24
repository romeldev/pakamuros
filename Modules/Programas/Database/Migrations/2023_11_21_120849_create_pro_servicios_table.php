<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProServiciosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pro_servicios', function (Blueprint $table) {
            $table->foreignId('IdServicio');
            $table->foreignId('IdPrograma')->constrained('pro_programas', 'IdPrograma');
            $table->primary(['IdServicio', 'IdPrograma']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pro_servicios');
    }
}
