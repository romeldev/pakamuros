<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsExtremidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsExtremidades', function (Blueprint $table) {
             $table->id('IdExtremidades');
            $table->string('Descripcion')->nullable();

        });
         DB::table('ObsExtremidades')->insert([
            ['Descripcion' => 'Sin Edema'],
            ['Descripcion' => 'Con Edema'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsExtremidades');
    }
}
