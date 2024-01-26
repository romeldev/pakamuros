<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\CondicionMaternaTableSeeder;

class CreateMCondicionesMaternasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_condiciones_maternas', function (Blueprint $table) {
            $table->id('IdCondicionMaterna');
            $table->string('Descripcion');
        });

        (new CondicionMaternaTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_condiciones_maternas');
    }
}
