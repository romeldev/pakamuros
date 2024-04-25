<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefCondicionesPacienteRefTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefCondicionesPacienteRef', function (Blueprint $table) {
            $table->id('IdCondicionPacienteRef');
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
        Schema::dropIfExists('RefCondicionesPacienteRef');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefCondicionesPacienteRef ON');
        DB::table('RefCondicionesPacienteRef')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefCondicionesPacienteRef OFF');
    }

    public function data()
    {
        return [
            [
                'IdCondicionPacienteRef' => 1,
                'Codigo' => 'E',
                'Descripcion' => 'ESTABLE',
            ],
            [
                'IdCondicionPacienteRef' => 2,
                'Codigo' => 'G',
                'Descripcion' => 'GRAVE',
            ],
            [
                'IdCondicionPacienteRef' => 3,
                'Codigo' => 'M',
                'Descripcion' => 'MAL ESTADO',
            ]
        ];
    }
}
