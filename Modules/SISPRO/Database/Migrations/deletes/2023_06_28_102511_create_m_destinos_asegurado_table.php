<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\DestinoAseguradoTableSeeder;

class CreateMDestinosAseguradoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_destinos_asegurado', function (Blueprint $table) {
            $table->id('IdDestinoAsegurado');
            $table->string('Descripcion');
        });

        (new DestinoAseguradoTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_destinos_asegurado');
    }
}
