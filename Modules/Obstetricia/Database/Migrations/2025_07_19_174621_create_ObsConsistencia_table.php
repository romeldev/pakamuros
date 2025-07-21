<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsConsistenciaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsConsistencia', function (Blueprint $table) {
              $table->id('IdConsistencia');
              $table->string('Descripcion')->nullable();
        });
         DB::table('ObsConsistencia')->insert([
            ['Descripcion' => 'Blanda'],
            ['Descripcion' => 'Dura'],
            ['Descripcion' => 'Intermedia'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsConsistencia');
    }
}
