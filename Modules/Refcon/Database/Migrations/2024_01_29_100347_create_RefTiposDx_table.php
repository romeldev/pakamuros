<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefTiposDxTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefTiposDx', function (Blueprint $table) {
            $table->id('IdTipoDx');
            $table->string('Codigo');
            $table->string('Descripcion');
        });

        $this->seed();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('RefReferenciasDiagnosticos', function (Blueprint $table) {
            $table->dropForeign(['refreferenciasdiagnosticos_idtipodx_foreign']);
        });

        Schema::dropIfExists('RefTiposDx');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefTiposDx ON');
        DB::table('RefTiposDx')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefTiposDx OFF');
    }

    public function data()
    {
        return [
            [ 'IdTipoDx' => 1, 'Codigo' => 'D', 'Descripcion' => 'DEFINITIVO' ],
            [ 'IdTipoDx' => 2, 'Codigo' => 'P', 'Descripcion' => 'PRESUNTIVO' ],
            [ 'IdTipoDx' => 3, 'Codigo' => 'R', 'Descripcion' => 'REPETITIVO' ],
        ];
    }
}
