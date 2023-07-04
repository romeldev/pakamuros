<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\ServicioTableSeeder;

class CreateMServiciosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_servicios', function (Blueprint $table) {
            $table->string('IdServicio')->primary();
            $table->string('Descripcion');
            $table->string('Hospitalaria')->nullable();
        });

        (new ServicioTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_servicios');
    }
}
