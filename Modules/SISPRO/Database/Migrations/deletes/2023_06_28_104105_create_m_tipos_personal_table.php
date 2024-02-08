<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\TipoPersonalTableSeeder;

class CreateMTiposPersonalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_tipos_personal', function (Blueprint $table) {
            $table->string('IdTipoPersonal')->primary();
            $table->string('Descripcion');
        });

        (new TipoPersonalTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_tipos_personal');
    }
}
