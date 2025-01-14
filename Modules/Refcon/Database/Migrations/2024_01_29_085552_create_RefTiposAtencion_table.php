<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefTiposAtencionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('RefTiposAtencion', function (Blueprint $table) {
            $table->id('IdTipoAtencion');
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
        Schema::table('RefReferencias', function (Blueprint $table) {
            $table->dropForeign(['IdTipoAtencion']);
        });

        Schema::dropIfExists('RefTiposAtencion');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefTiposAtencion ON');
        DB::table('RefTiposAtencion')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefTiposAtencion OFF');
    }

    public function data()
    {
        return [
            [
                "IdTipoAtencion" => 1,
                "Codigo" => "R",
                "Descripcion" => "REFERENCIA"
            ],
            [
                "IdTipoAtencion" => 2,
                "Codigo" => "C",
                "Descripcion" => "CONTRAREFERENCIA"
            ],
        ];
    }
}
