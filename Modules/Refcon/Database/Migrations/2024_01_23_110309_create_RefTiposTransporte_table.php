<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefTiposTransporteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefTiposTransporte', function (Blueprint $table) {
            $table->id('IdTipoTransporte');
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
        Schema::dropIfExists('RefTiposTransporte');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefTiposTransporte ON');
        DB::table('RefTiposTransporte')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefTiposTransporte OFF');
    }

    public function data()
    {
        return [
            [
                "IdTipoTransporte" => 1,
                "Codigo" => "A",
                "Descripcion" => "AEREO"
            ],
            [
                "IdTipoTransporte" => 2,
                "Codigo" => "F",
                "Descripcion" => "FLUVIAL"
            ],
            [
                "IdTipoTransporte" => 3,
                "Codigo" => "M",
                "Descripcion" => "MARITIMO"
            ],
            [
                "IdTipoTransporte" => 4,
                "Codigo" => "T",
                "Descripcion" => "TERRESTRE"
            ]
        ];
    }
}
