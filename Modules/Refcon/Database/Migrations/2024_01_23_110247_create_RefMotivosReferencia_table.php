<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefMotivosReferenciaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefMotivosReferencia', function (Blueprint $table) {
            $table->string('IdMotivoReferencia');
            $table->string('Descripcion');

            $table->primary('IdMotivoReferencia');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefMotivosReferencia');
    }
}
