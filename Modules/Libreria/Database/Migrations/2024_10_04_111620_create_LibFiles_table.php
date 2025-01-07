<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLibFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('LibFiles', function (Blueprint $table) {
            $table->id('IdFile');
            $table->uuid('Uuid');
            $table->string('BasePath');
            $table->string('Nombre');
            $table->string('Extension');
            $table->unsignedBigInteger('IdUsuario')->nullable();
            $table->softDeletes();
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
        Schema::dropIfExists('LibFiles');
    }
}
