<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateCqxProcedenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_procedencias', function (Blueprint $table) {
            $table->id('IdProcedencia');
            $table->string("Descripcion")->nullable();
        });


        DB::unprepared('SET IDENTITY_INSERT cqx_procedencias ON');
        DB::table('cqx_procedencias')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT cqx_procedencias OFF');

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_procedencias');
    }

    public function data()
    {
        return [
            [ 'IdProcedencia' => 1, 'Descripcion' => 'CIRUGIA GENERAL' ],
            [ 'IdProcedencia' => 2, 'Descripcion' => 'CIRUGIA LAPAROSCOPICA' ],
            [ 'IdProcedencia' => 3, 'Descripcion' => 'NEUROCIRUGIA COLUMNA' ],
            [ 'IdProcedencia' => 4, 'Descripcion' => 'NEUROCIRUGIA CABEZA' ],
            [ 'IdProcedencia' => 5, 'Descripcion' => 'OFTAMOLOGIA' ],
        ];
    }
}
