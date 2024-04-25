<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefMotivosReferenciaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefMotivosReferencia', function (Blueprint $table) {
            $table->id('IdMotivoReferencia');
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
        Schema::dropIfExists('RefMotivosReferencia');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefMotivosReferencia ON');
        DB::table('RefMotivosReferencia')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefMotivosReferencia OFF');
    }

    public function data()
    {
        return [
            [
                "IdMotivoReferencia" => 1,
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA (POR EL NIVEL DEL EESS)"
            ],
            [
                "IdMotivoReferencia" => 2,
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR CARECER DE DETERMINADO ESPECIALISTA"
            ],
            [
                "IdMotivoReferencia" => 3,
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR  CARECER DE DETERMINADO INSUMO"
            ],
            [
                "IdMotivoReferencia" => 4,
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR NO CONTAR CON DETERMINADO SERVICIO OPERATIVO"
            ],
            [
                "IdMotivoReferencia" => 5,
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR SERVICIO EN REPARACIÓN"
            ],
            [
                "IdMotivoReferencia" => 6,
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR SERVICIO SATURADO"
            ],
            [
                "IdMotivoReferencia" => 7,
                "Descripcion" => "POR SER TITULAR ESSALUD"
            ],
            [
                "IdMotivoReferencia" => 8,
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR CARECER DE DETERMINADO EQUIPO"
            ],
            [
                "IdMotivoReferencia" => 9,
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR CARECER DE DETERMINADO INFRAESTRUCTURA"
            ]
        ];
    }
}
