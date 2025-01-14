<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefMotivosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        dd('Stop in RefMotivos');
        Schema::create('RefMotivos', function (Blueprint $table) {
            $table->string('Codigo', 2);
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
        Schema::dropIfExists('RefMotivosReferencia');
        Schema::dropIfExists('RefMotivos');
    }

    public function seed()
    {
        // DB::unprepared('SET IDENTITY_INSERT RefMotivos ON');
        DB::table('RefMotivos')->insert($this->data());
        // DB::unprepared('SET IDENTITY_INSERT RefMotivos OFF');
    }

    public function data()
    {
        return [
            [
                "Codigo" => "1",
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA (POR EL NIVEL DEL EESS)"
            ],
            [
                "Codigo" => "2",
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR CARECER DE DETERMINADO ESPECIALISTA"
            ],
            [
                "Codigo" => "3",
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR  CARECER DE DETERMINADO INSUMO"
            ],
            [
                "Codigo" => "4",
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR NO CONTAR CON DETERMINADO SERVICIO OPERATIVO"
            ],
            [
                "Codigo" => "5",
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR SERVICIO EN REPARACIÓN"
            ],
            [
                "Codigo" => "6",
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR SERVICIO SATURADO"
            ],
            [
                "Codigo" => "7",
                "Descripcion" => "POR SER TITULAR ESSALUD"
            ],
            [
                "Codigo" => "8",
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR CARECER DE DETERMINADO EQUIPO"
            ],
            [
                "Codigo" => "9",
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR CARECER DE DETERMINADO INFRAESTRUCTURA"
            ]
        ];
    }
}
