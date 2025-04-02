<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateCqxTiposInstrumentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_tipos_instrumentos', function (Blueprint $table) {
            $table->id('IdTipoInstrumento');
            $table->string("Descripcion")->nullable();
        });


        DB::unprepared('SET IDENTITY_INSERT cqx_tipos_instrumentos ON');
        DB::table('cqx_tipos_instrumentos')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT cqx_tipos_instrumentos OFF');

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_tipos_instrumentos');
    }

    public function data()
    {
        return [
            [ 'IdTipoInstrumento' => 1, 'Descripcion' => 'Instrumental cx' ],
            [ 'IdTipoInstrumento' => 2, 'Descripcion' => 'Equipo de ropa' ],
        ];
    }
}
