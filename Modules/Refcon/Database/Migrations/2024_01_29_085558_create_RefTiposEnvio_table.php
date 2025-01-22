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
            $table->string('Codigo', 1);
            $table->string('Descripcion');
            $table->primary('Codigo');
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
        Schema::dropIfExists('RefTiposEnvio');
    }

    public function seed()
    {
        // DB::unprepared('SET IDENTITY_INSERT RefTiposEnvio ON');
        DB::table('RefTiposEnvio')->insert($this->data());
        // DB::unprepared('SET IDENTITY_INSERT RefTiposEnvio OFF');
    }

    public function data()
    {
        return [
            [
                "Codigo" => "R",
                "Descripcion" => "REFERENCIA"
            ],
            [
                "Codigo" => "C",
                "Descripcion" => "CONTRAREFERENCIA"
            ],
        ];
    }
}
