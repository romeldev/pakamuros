<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateCqxTiposAnestesiaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_tipos_anestesia', function (Blueprint $table) {
            $table->id('IdTipoAnestesia');
            $table->string("Descripcion")->nullable();
        });


        DB::unprepared('SET IDENTITY_INSERT cqx_tipos_anestesia ON');
        DB::table('cqx_tipos_anestesia')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT cqx_tipos_anestesia OFF');

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_tipos_anestesia');
    }

    public function data()
    {
        return [
            [ 'IdTipoAnestesia' => 1, 'Descripcion' => 'Anestesia General inhalatoria' ],
            [ 'IdTipoAnestesia' => 2, 'Descripcion' => 'Anestesia General endovenosa' ],
            [ 'IdTipoAnestesia' => 3, 'Descripcion' => 'Anestesia General Balanceada' ],
            [ 'IdTipoAnestesia' => 4, 'Descripcion' => 'Anestesia General con intubación endotraqueal.' ],
            [ 'IdTipoAnestesia' => 5, 'Descripcion' => 'Atención Anestésica supervisada' ],
            [ 'IdTipoAnestesia' => 6, 'Descripcion' => 'Anestesia Local' ],
            [ 'IdTipoAnestesia' => 7, 'Descripcion' => 'Anestesia Local + Sedación' ],
            [ 'IdTipoAnestesia' => 8, 'Descripcion' => 'Anestesia Neuroaxial Raquídeo' ],
            [ 'IdTipoAnestesia' => 9, 'Descripcion' => 'Anestesia Neuroaxial Epidural Lumbar.' ],
            [ 'IdTipoAnestesia' => 10, 'Descripcion' => 'Anestesia Neuroaxial Epidural Torácica' ],
            [ 'IdTipoAnestesia' => 11, 'Descripcion' => 'Anestesia Neuroaxial Epidural Cervical .' ],
            [ 'IdTipoAnestesia' => 12, 'Descripcion' => 'Anestesia Neuroaxial Raquídeo con catéter epidural' ],
            [ 'IdTipoAnestesia' => 13, 'Descripcion' => 'Anestesia Regional : Bloqueo de Plexos nerviosos.' ],
            [ 'IdTipoAnestesia' => 14, 'Descripcion' => 'Anestesia Regional : Bloqueo de Nervio Periférico.' ],
            [ 'IdTipoAnestesia' => 15, 'Descripcion' => 'Anestesia Regional: Bloqueo Interfascial' ],
            [ 'IdTipoAnestesia' => 16, 'Descripcion' => 'Anestesia Peribulbar ' ],
            [ 'IdTipoAnestesia' => 17, 'Descripcion' => 'Anestesia Retrobulbar' ],
        ];

    }
}
