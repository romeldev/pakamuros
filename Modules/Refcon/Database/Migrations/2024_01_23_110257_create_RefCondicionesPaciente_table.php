<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefCondicionesPacienteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Schema::create('RefCondicionesPacienteCon', function (Blueprint $table) {
        //     $table->id('IdCondicionPacienteCon');
        //     $table->string('Codigo');
        //     $table->string('Descripcion');
        // });

        // $this->seed();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefCondicionesPaciente');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefCondicionesPacienteCon ON');
        DB::table('RefCondicionesPacienteCon')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefCondicionesPacienteCon OFF');
    }

    public function data()
    {
        return [
            [
                'IdCondicionPacienteCon' => 1,
                "Codigo" => "AA",
                "Descripcion" => "ATENDIDO POR APOYO AL DIAGNOSTICO"
            ],
            [
                'IdCondicionPacienteCon' => 2,
                "Codigo" => "C",
                "Descripcion" => "CURADO"
            ],
            [
                'IdCondicionPacienteCon' => 3,
                "Codigo" => "D",
                "Descripcion" => "DESERCION"
            ],
            [
                'IdCondicionPacienteCon' => 4,
                "Codigo" => "F",
                "Descripcion" => "FALLECIDO"
            ],
            [
                'IdCondicionPacienteCon' => 5,
                "Codigo" => "ME",
                "Descripcion" => "MEJORADO"
            ],
            [
                'IdCondicionPacienteCon' => 6,
                "Codigo" => "RV",
                "Descripcion" => "RETIRO VOLUNTARIO"
            ],
        ];
    }
}
