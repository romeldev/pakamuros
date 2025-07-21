<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsOlorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsOlor', function (Blueprint $table) {
           $table->id('IdOlor');
            $table->string('Descripcion')->nullable();

            
        });
           // Insertar valores por defecto
        DB::table('ObsOlor')->insert([
            ['Descripcion' => 'Con Mal Olor'],
            ['Descripcion' => 'Sin Mal Olor'],
        ]);
        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsOlor');
    }
}
