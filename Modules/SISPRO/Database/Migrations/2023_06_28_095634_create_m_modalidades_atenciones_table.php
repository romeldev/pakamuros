<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\ModalidadAtencionTableSeeder;

class CreateMModalidadesAtencionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_modalidades_atenciones', function (Blueprint $table) {
            $table->id('IdModalidadAtencion');
            $table->string('Descripcion');
        });

        (new ModalidadAtencionTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_modalidades_atenciones');
    }
}
