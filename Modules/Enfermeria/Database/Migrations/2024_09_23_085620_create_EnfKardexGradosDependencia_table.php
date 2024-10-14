<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateEnfKardexGradosDependenciaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexGradosDependencia', function (Blueprint $table) {
            $table->id('IdGradoDependencia');
            $table->string('Descripcion');
        });
        DB::table('EnfKardexGradosDependencia')->insert(
            [
                ['Descripcion' => 'I'],
                ['Descripcion' => 'II'],
                ['Descripcion' => 'III'],
                ['Descripcion' => 'IV'],
                ['Descripcion' => 'V'],
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfKardexGradosDependencia');
    }
}
