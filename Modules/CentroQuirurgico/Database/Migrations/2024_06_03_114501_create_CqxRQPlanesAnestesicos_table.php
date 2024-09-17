<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\CentroQuirurgico\Models\RQPlanAnestesico;

class CreateCqxRQPlanesAnestesicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CqxRQPlanesAnestesicos', function (Blueprint $table) {
            $table->id('IdPlan');
            $table->string('Descripcion');
        });
        RQPlanAnestesico::insert([
            ['Descripcion' => 'Anestesia General inhalatoria'],
            ['Descripcion' => 'Anestesia General endovenosa'],
            ['Descripcion' => 'Anestesia General Balanceada'],
            ['Descripcion' => 'Anestesia General con intubación endotraqueal'],
            ['Descripcion' => 'Atención Anestésica supervisada'],
            ['Descripcion' => 'Anestesia Local'],
            ['Descripcion' => 'Anestesia Local + Sedación'],
            ['Descripcion' => 'Anestesia Neuroaxial Raquídeo'],
            ['Descripcion' => 'Anestesia Neuroaxial Epidural Lumbar'],
            ['Descripcion' => 'Anestesia Neuroaxial Epidural Torácica'],
            ['Descripcion' => 'Anestesia Neuroaxial Epidural Cervical'],
            ['Descripcion' => 'Anestesia Neuroaxial Raquídeo con catéter epidural'],
            ['Descripcion' => 'Anestesia Regional: Bloqueo de Plexos nerviosos'],
            ['Descripcion' => 'Anestesia Regional: Bloqueo de Nervio Periférico'],
            ['Descripcion' => 'Anestesia Regional: Bloqueo Interfascial'],
            ['Descripcion' => 'Anestesia Peribulbar'],
            ['Descripcion' => 'Anestesia Retrobulbar'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('CqxRQPlanesAnestesicos');
    }
}
