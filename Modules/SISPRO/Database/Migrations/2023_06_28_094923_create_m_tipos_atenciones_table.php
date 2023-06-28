<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\TipoAtencionTableSeeder;

class CreateMTiposAtencionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_tipos_atenciones', function (Blueprint $table) {
            $table->id('IdTipoAtencion');
            $table->string('Descripcion');
        });

        (new TipoAtencionTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_tipos_atenciones');
    }
}
