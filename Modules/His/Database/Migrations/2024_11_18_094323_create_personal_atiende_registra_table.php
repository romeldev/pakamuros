<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonalAtiendeRegistraTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('PersonalAtiendeRegistra', function (Blueprint $table) {
            $table->unsignedBigInteger('IdHisAtencion')->primary();
            //$table->bigInteger('IdEmple')
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('PersonalAtiendeRegistra');
    }
}
