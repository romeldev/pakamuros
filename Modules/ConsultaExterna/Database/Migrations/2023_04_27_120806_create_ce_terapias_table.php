<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\ConsultaExterna\Database\Seeders\TerapiaTableSeeder;

class CreateCeTerapiasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_terapias', function (Blueprint $table) {
            $table->id('IdTerapia');
            $table->foreignId('IdTipoTerapia')->constrained('ce_tipos_terapias', 'IdTipoTerapia');
            $table->text('Descripcion');
            $table->string('Codigo');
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
        Schema::dropIfExists('ce_terapias');
    }
}
