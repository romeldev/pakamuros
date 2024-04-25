<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSmTestigosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sisjaen')->create('sm_Testigos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('ApellidoPaterno');
            $table->string('ApellidoMaterno');
            $table->string('Nombres');
            $table->string('DNI');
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
        Schema::dropIfExists('sm_Testigos');
    }
}
