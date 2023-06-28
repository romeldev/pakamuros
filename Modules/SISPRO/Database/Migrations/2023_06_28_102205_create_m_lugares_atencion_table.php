<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\LugarAtencionTableSeeder;

class CreateMLugaresAtencionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_lugares_atencion', function (Blueprint $table) {
            $table->id('IdLugarAtencion');
            $table->string('Descripcion');
        });

        (new LugarAtencionTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_lugares_atencion');
    }
}
