<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxSalasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_salas', function (Blueprint $table) {
            $table->id('IdSala');
            $table->string('Nombre');
            $table->foreignId('IdTipoServicio');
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
        Schema::dropIfExists('cqx_salas');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT cqx_salas ON');
        DB::table('cqx_salas')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT cqx_salas OFF');
    }

    public function data()
    {
        return [
            [ 'IdSala' => 1, 'Nombre' => 'Sala 1', 'IdTipoServicio' => 1 ],
            [ 'IdSala' => 2, 'Nombre' => 'Sala 2', 'IdTipoServicio' => 1 ],
            [ 'IdSala' => 3, 'Nombre' => 'Sala 3', 'IdTipoServicio' => 1 ],
            [ 'IdSala' => 4, 'Nombre' => 'Sala 4', 'IdTipoServicio' => 3 ],
            [ 'IdSala' => 5, 'Nombre' => 'Sala 5', 'IdTipoServicio' => 3 ],
            [ 'IdSala' => 6, 'Nombre' => 'Sala 6', 'IdTipoServicio' => 3 ],
        ];
    }
}
