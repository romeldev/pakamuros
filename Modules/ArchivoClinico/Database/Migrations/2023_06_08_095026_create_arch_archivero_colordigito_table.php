<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateArchArchiveroColordigitoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('arch_archivero_colordigito', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('archivero_id');
            $table->unsignedBigInteger('colordigito_id');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('arch_archivero_colordigito');
    }
}
