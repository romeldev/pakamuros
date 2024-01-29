<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Refcon\Database\Seeders\TipoDocumentoTableSeeder;

class CreateRefTiposDocumentoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefTiposDocumento', function (Blueprint $table) {
            $table->id('IdTipoDocumento');
            $table->string('Descripcion');
        });

        (new TipoDocumentoTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefTiposDocumento');
    }
}
