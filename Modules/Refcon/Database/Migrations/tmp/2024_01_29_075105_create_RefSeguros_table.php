<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefSegurosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefSeguros', function (Blueprint $table) {
            $table->id('IdSeguro');
            $table->string('Codigo', 3);
            $table->string('Descripcion');
            $table->string('CodigoFinanciador', 2);

            $table->index(['Codigo', 'CodigoFinanciador']);
            $table->foreign('CodigoFinanciador')->references('Codigo')->on('RefFinanciadores');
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
        Schema::dropIfExists('RefSeguros');
    }

    public function seed()
    {
        // DB::unprepared('SET IDENTITY_INSERT RefSeguros ON');
        DB::table('RefSeguros')->insert($this->data());
        // DB::unprepared('SET IDENTITY_INSERT RefSeguros OFF');
    }

    public function data()
    {
        return [
            [ 'Codigo' => '1', 'Descripcion' => 'SIS GRATUITO', 'CodigoFinanciador' => '2' ],
            [ 'Codigo' => '2', 'Descripcion' => 'SIS INDEPENDIENTE', 'CodigoFinanciador' => '2' ],
            [ 'Codigo' => '3', 'Descripcion' => 'SIS MICROEMPRESAS', 'CodigoFinanciador' => '2' ],
            [ 'Codigo' => '4', 'Descripcion' => 'SIS EMPRENDEDOR', 'CodigoFinanciador' => '2' ],
            [ 'Codigo' => '5', 'Descripcion' => 'SIS PARA TODOS', 'CodigoFinanciador' => '2' ],
        ];
    }
}
