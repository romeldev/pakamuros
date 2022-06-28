<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateGruposSanguineosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_grupos_sanguineos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->boolean('estado')->default(true);
        });
        DB::table('bs_grupos_sanguineos')->insert([
            ['nombre' => 'O-'],
            ['nombre' => 'O+'],
            ['nombre' => 'A-'],
            ['nombre' => 'A+'],
            ['nombre' => 'B-'],
            ['nombre' => 'B+'],
            ['nombre' => 'AB-'],
            ['nombre' => 'AB+'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_grupos_sanguineos');
    }
}
