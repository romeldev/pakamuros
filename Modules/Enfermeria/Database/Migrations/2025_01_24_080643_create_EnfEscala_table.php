<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfEscalaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfEscala', function (Blueprint $table) {
            $table->id('Id');
            $table->string('Codigo');
            $table->string('Descripcion');
        });
    }

    public function down()
    {
        Schema::dropIfExists('EnfEscala');
    }
}
