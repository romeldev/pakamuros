<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefColegiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefColegios', function (Blueprint $table) {
            $table->id('IdColegio');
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
        Schema::dropIfExists('RefColegios');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefColegios ON');
        DB::table('RefColegios')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefColegios OFF');
    }

    public function data()
    {
        return [
            [ 'IdColegio' => 0,	'Descripcion' => 'PERSONAL DE SALUD SIN COLEGIATURA' ],
            [ 'IdColegio' => 1,	'Descripcion' => 'COLEGIO MEDICO DE PERU' ],
            [ 'IdColegio' => 2,	'Descripcion' => 'COLEGIO QUIMICO FARMACEUTICO DEL PERU' ],
            [ 'IdColegio' => 3,	'Descripcion' => 'COLEGIO ODONTOLOGICO DEL PERU' ],
            [ 'IdColegio' => 4,	'Descripcion' => 'COLEGIO DE BIOLOGOS DEL PERU' ],
            [ 'IdColegio' => 5,	'Descripcion' => 'COLEGIO DE OBSTETRICES DEL PERU' ],
            [ 'IdColegio' => 6,	'Descripcion' => 'COLEGIO DE ENFERMEROS DEL PERU' ],
            [ 'IdColegio' => 7,	'Descripcion' => 'COLEGIO DE TRABAJADORES SOCIALES DEL PERU' ],
            [ 'IdColegio' => 8,	'Descripcion' => 'COLEGIO DE PSICOLOGOS DEL PERU' ],
            [ 'IdColegio' => 9,	'Descripcion' => 'COLEGIO TECNOLOGO MEDICO DEL PERU' ],
            [ 'IdColegio' => 10, 'Descripcion' => 'COLEGIO DE NUTRICIONISTAS DEL PERU' ],
            [ 'IdColegio' => 11, 'Descripcion' => 'COLEGIO MEDICO VETERINARIO DEL PERU' ],
        ];
    }
}
