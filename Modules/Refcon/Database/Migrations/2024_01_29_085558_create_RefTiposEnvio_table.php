<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefTiposEnvioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefTiposEnvio', function (Blueprint $table) {
            $table->id('IdTipoEnvio');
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
            $table->dropForeign(['IdTipoEnvio']);
        });

        Schema::dropIfExists('RefTiposEnvio');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefTiposEnvio ON');
        DB::table('RefTiposEnvio')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefTiposEnvio OFF');
    }

    public function data()
    {
        return [
            [
                "IdTipoEnvio" => 1,
                "Codigo" => "R",
                "Descripcion" => "REFERENCIA"
            ],
            [
                "IdTipoEnvio" => 2,
                "Codigo" => "C",
                "Descripcion" => "CONTRAREFERENCIA"
            ],
        ];
    }
}
