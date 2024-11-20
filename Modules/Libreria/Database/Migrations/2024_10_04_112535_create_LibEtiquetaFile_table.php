<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLibEtiquetaFileTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('LibEtiquetaFile', function (Blueprint $table) {
            $table->foreignId('IdEtiqueta')->references('IdEtiqueta')->on('LibEtiquetas');
            $table->foreignId('IdFile')->references('IdFile')->on('LibFiles');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('LibEtiquetaFile');
    }
}
