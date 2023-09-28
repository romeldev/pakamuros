<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\IieeTableSeeder;

class CreateMIieesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_iiees', function (Blueprint $table) {
            $table->id('IdIiee');
            $table->string('Codigo');
            $table->string('Descripcion');
        });

        (new IieeTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_iiees');
    }
}
