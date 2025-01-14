<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefUnidadesTiempoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefUnidadesTiempo', function (Blueprint $table) {
            $table->id('IdUnidadTiempo');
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
        Schema::table('RefReferenciasTratamientos', function (Blueprint $table) {
            $table->dropForeign(['IdUnidadTiempo']);
        });

        Schema::dropIfExists('RefUnidadesTiempo');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefUnidadesTiempo ON');
        DB::table('RefUnidadesTiempo')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefUnidadesTiempo OFF');
    }

    public function data()
    {
        return [
            [
                "IdUnidadTiempo" => 1,
                "Codigo" => "31",
                "Descripcion" => "DÍA"
            ],
            [
                "IdUnidadTiempo" => 2,
                "Codigo" => "81",
                "Descripcion" => "HORA"
            ],
            [
                "IdUnidadTiempo" => 3,
                "Codigo" => "82",
                "Descripcion" => "MES"
            ],
            [
                "IdUnidadTiempo" => 4,
                "Codigo" => "83",
                "Descripcion" => "AÑO"
            ],
            [
                "IdUnidadTiempo" => 5,
                "Codigo" => "84",
                "Descripcion" => "MINUTO"
            ],
            [
                "IdUnidadTiempo" => 6,
                "Codigo" => "85",
                "Descripcion" => "SEGUNDO"
            ],
        ];
    }
}
