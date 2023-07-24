<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\InstitucionSeguroTableSeeder;

class CreateMInstitucionesSeguroTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_instituciones_seguro', function (Blueprint $table) {
            $table->id('IdInstitucionSeguro');
            $table->string('Descripcion');
        });

        (new InstitucionSeguroTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_instituciones_seguro');
    }
}
