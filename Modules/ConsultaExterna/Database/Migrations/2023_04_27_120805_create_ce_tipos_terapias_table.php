<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\ConsultaExterna\Database\Seeders\TipoTerapiaTableSeeder;

class CreateCeTiposTerapiasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_tipos_terapias', function (Blueprint $table) {
            $table->id('IdTipoTerapia');
            $table->string('Descripcion');
        });

        (new TipoTerapiaTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_tipos_terapias');
    }
}
