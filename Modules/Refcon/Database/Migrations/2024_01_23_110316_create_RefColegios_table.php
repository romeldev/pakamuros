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
        Schema::dropIfExists('RefColegios');
    }

    public function seed()
    {
        // DB::unprepared('SET IDENTITY_INSERT RefColegios ON');
        DB::table('RefColegios')->insert($this->data());
        // DB::unprepared('SET IDENTITY_INSERT RefColegios OFF');
    }

    public function data()
    {
        return [
            [ 'Codigo' => '00',	'Descripcion' => 'PERSONAL DE SALUD SIN COLEGIATURA' ],
            [ 'Codigo' => '01',	'Descripcion' => 'COLEGIO MEDICO DE PERU' ],
            [ 'Codigo' => '02',	'Descripcion' => 'COLEGIO QUIMICO FARMACEUTICO DEL PERU' ],
            [ 'Codigo' => '03',	'Descripcion' => 'COLEGIO ODONTOLOGICO DEL PERU' ],
            [ 'Codigo' => '04',	'Descripcion' => 'COLEGIO DE BIOLOGOS DEL PERU' ],
            [ 'Codigo' => '05',	'Descripcion' => 'COLEGIO DE OBSTETRICES DEL PERU' ],
            [ 'Codigo' => '06',	'Descripcion' => 'COLEGIO DE ENFERMEROS DEL PERU' ],
            [ 'Codigo' => '07',	'Descripcion' => 'COLEGIO DE TRABAJADORES SOCIALES DEL PERU' ],
            [ 'Codigo' => '08',	'Descripcion' => 'COLEGIO DE PSICOLOGOS DEL PERU' ],
            [ 'Codigo' => '09',	'Descripcion' => 'COLEGIO TECNOLOGO MEDICO DEL PERU' ],
            [ 'Codigo' => '10', 'Descripcion' => 'COLEGIO DE NUTRICIONISTAS DEL PERU' ],
            [ 'Codigo' => '11', 'Descripcion' => 'COLEGIO MEDICO VETERINARIO DEL PERU' ],
        ];
    }
}
