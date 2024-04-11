<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHisLabTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('HisLab', function (Blueprint $table) {
            $table->unsignedBigInteger('Codigo')->primary();
            $table->string('Valor', 10)->unique();
            $table->string('Descripcion', 200);
            $table->string('Estado',1)->default('1');
            //$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('HisLab');
    }
}
