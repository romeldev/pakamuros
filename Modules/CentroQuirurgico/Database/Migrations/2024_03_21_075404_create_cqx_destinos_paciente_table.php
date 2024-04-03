<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateCqxDestinosPacienteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_destinos_paciente', function (Blueprint $table) {
            $table->id('IdDestinoPaciente');
            $table->string("Descripcion")->nullable();
        });


        DB::unprepared('SET IDENTITY_INSERT cqx_destinos_paciente ON');
        DB::table('cqx_destinos_paciente')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT cqx_destinos_paciente OFF');

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_destinos_paciente');
    }

    public function data()
    {
        return [
            [ 'IdDestinoPaciente' => 1, 'Descripcion' => 'URPA' ],
            [ 'IdDestinoPaciente' => 2, 'Descripcion' => 'UCIN' ],
            [ 'IdDestinoPaciente' => 3, 'Descripcion' => 'UCI' ],
            [ 'IdDestinoPaciente' => 4, 'Descripcion' => 'HOSPITALIZACION' ],
            [ 'IdDestinoPaciente' => 5, 'Descripcion' => 'OTROS' ],
        ];
    }
}
