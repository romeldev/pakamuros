<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\GradoIeTableSeeder;

class CreateMGradosIeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_grados_ie', function (Blueprint $table) {
            $table->id('IdGrado');
            $table->string('Descripcion');
            $table->integer('IdNivel');
        });

        (new GradoIeTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_grados_ie');
    }
}
