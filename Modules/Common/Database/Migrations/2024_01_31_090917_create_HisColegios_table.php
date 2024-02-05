<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Database\Seeders\HisColegioTableSeeder;

class CreateHisColegiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('HisColegios', function (Blueprint $table) {
            $table->id('IdColegio');
            $table->string('Descripcion');
            $table->string('CodigoSis')->nullable();
            $table->string('CodigoRefcon')->nullable();
        });

        (new HisColegioTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('HisColegios');
    }
}
