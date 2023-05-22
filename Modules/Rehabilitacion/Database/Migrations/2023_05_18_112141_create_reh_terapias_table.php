<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Rehabilitacion\Database\Seeders\TerapiaTableSeeder;

class CreateRehTerapiasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reh_terapias', function (Blueprint $table) {
            $table->id('IdTerapia');
            $table->string('Descripcion');
        });

        (new TerapiaTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reh_terapias');
    }
}
