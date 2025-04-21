<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoTipoBiopsiaPiezaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoTipoBiopsiaPieza', function (Blueprint $table) {
            $table->id('IdBiopsiaPieza');
            $table->string('Descripcion')->nullable();
        });
        // Insertar datos directamente después de la creación de la tabla
        DB::connection('sigh')->table('AnatoTipoBiopsiaPieza')->insert([
            ['Descripcion' => 'BIOPSIA QUIRÚRGICA'],//1
            ['Descripcion' => 'PIEZA QUIRÚRGICA'],//2
        ]);
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoTipoBiopsiaPieza');
    }
}
