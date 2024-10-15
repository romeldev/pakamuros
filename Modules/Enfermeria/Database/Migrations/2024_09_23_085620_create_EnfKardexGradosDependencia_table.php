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
            $table->string('Abreviatura');
        });
        DB::table('EnfKardexGradosDependencia')->insert(
            [
                ['Descripcion' => '(I) Mínima', 'Abreviatura' => 'I'],
                ['Descripcion' => '(II) Parcial', 'Abreviatura' => 'II'],
                ['Descripcion' => '(III) Intermedia', 'Abreviatura' => 'III'],
                ['Descripcion' => '(IV) Intensiva', 'Abreviatura' => 'IV'],
                ['Descripcion' => '(V) Muy Especializada', 'Abreviatura' => 'V']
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
