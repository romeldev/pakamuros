<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProControlesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pro_controles', function (Blueprint $table) {
            $table->id('IdControl');
            $table->foreignId('IdPeriodo')->constrained('pro_periodos', 'IdPeriodo');
            $table->foreignId('IdAtencion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pro_controles');
    }
}
