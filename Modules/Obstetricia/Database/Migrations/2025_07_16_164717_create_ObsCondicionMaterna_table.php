<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsCondicionMaternaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsCondicionMaterna', function (Blueprint $table) {
            $table->id('IdCondicionMaterna');
            $table->string('Descripcion')->nullable();
        });
        // Insertar datos por defecto
        DB::table('ObsCondicionMaterna')->insert([
            ['Descripcion' => 'Gestante'],
            ['Descripcion' => 'Paciente puérpera y/o post operada'],
            ['Descripcion' => 'No gestante'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsCondicionMaterna');
    }
}
