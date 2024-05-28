<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefTiposRegistroTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefTiposRegistro', function (Blueprint $table) {
            $table->id('IdTipoRegistro');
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
        Schema::dropIfExists('RefTiposRegistro');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefTiposRegistro ON');
        DB::table('RefTiposRegistro')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefTiposRegistro OFF');
    }

    public function data()
    {
        return [
            [ 'IdTipoRegistro' => 1, 'Descripcion' => 'SIHCE Primer Nivel' ],
            [ 'IdTipoRegistro' => 2, 'Descripcion' => 'SIHCE Hospitalario' ],
            [ 'IdTipoRegistro' => 3, 'Descripcion' => 'Refcon' ],
            [ 'IdTipoRegistro' => 4, 'Descripcion' => 'SIHCE Externos' ],
            [ 'IdTipoRegistro' => 5, 'Descripcion' => 'Proceso RENIEC' ],
            [ 'IdTipoRegistro' => 6, 'Descripcion' => 'Teleatiendo' ],
        ];
    }
}
