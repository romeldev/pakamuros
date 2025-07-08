<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsGradoEncajamientoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsGradoEncajamiento', function (Blueprint $table) {
            $table->id('IdGradoEncajamiento');
            $table->string('Descripcion')->nullable();
        });

        // Insertar valores por defecto
        DB::table('ObsGradoEncajamiento')->insert([
            ['Descripcion' => 'Encajado'],
            ['Descripcion' => 'No Encajado'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsGradoEncajamiento');
    }
}
