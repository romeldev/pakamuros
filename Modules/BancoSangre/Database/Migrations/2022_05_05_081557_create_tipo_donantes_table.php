<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTipoDonantesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_tipos_donante', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 25)->unique();
            $table->boolean('estado')->default(true);
            $table->boolean('req_paciente')->default(false);

            $table->timestamps();
        });

        DB::table('bs_tipos_donante')->insert(
            [
                ['nombre' => 'AFÉRESIS' ,'req_paciente' => false],
                ['nombre' => 'AUTÓLOGO' ,'req_paciente' => true],
                ['nombre' => 'DEPOSITO' ,'req_paciente' => false],
                ['nombre' => 'DIRIGIDO' ,'req_paciente' => true],
                ['nombre' => 'REPOSICIÓN' ,'req_paciente' => true],
                ['nombre' => 'SANGRE TOTAL' ,'req_paciente' => false],
                ['nombre' => 'VOLUNTARIO' ,'req_paciente' => false],
                ['nombre' => 'REMUNERADO' ,'req_paciente' => false],
                ['nombre' => 'OTRO' ,'req_paciente' => false],
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_tipos_donante');
    }
}
