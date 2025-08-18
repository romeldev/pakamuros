<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNivelesImpactoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('NivelesImpacto', function (Blueprint $table) {
            $table->id('IdNivelImpacto');
            $table->string('Descripcion')->nullable();
        });
        DB::table('NivelesImpacto')->insert([
            ['Descripcion' => 'Leve'],
            ['Descripcion' => 'Moderado'],
            ['Descripcion' => 'Severo'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('NivelesImpacto');
    }
}
