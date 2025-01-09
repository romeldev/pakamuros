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
        Schema::dropIfExists('RefTiposAtencion');
    }

    public function seed()
    {
        // DB::unprepared('SET IDENTITY_INSERT RefTiposAtencion ON');
        DB::table('RefTiposAtencion')->insert($this->data());
        // DB::unprepared('SET IDENTITY_INSERT RefTiposAtencion OFF');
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
