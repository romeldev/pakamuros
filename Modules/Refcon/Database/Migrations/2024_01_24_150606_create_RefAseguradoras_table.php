<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Refcon\Database\Seeders\AseguradoraTableSeeder;

class CreateRefAseguradorasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefAseguradoras', function (Blueprint $table) {
            $table->id('IdAseguradora');
            $table->string('Descripcion');
        });

        (new AseguradoraTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefAseguradoras');
    }
}
