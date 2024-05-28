<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefFinanciadoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefFinanciadores', function (Blueprint $table) {
            $table->id('IdFinanciador');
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
        Schema::dropIfExists('RefFinanciadores');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefFinanciadores ON');
        DB::table('RefFinanciadores')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefFinanciadores OFF');
    }

    public function data()
    {
        return [
            [ 'IdFinanciador' => 1, 'Descripcion' => 'Usuario' ],
            [ 'IdFinanciador' => 2, 'Descripcion' => 'SIS' ],
            [ 'IdFinanciador' => 3, 'Descripcion' => 'Essalud' ],
            [ 'IdFinanciador' => 4, 'Descripcion' => 'SOAT' ],
            [ 'IdFinanciador' => 5, 'Descripcion' => 'FAP' ],
            [ 'IdFinanciador' => 6, 'Descripcion' => 'Sanidad Naval' ],
            [ 'IdFinanciador' => 7, 'Descripcion' => 'Sanidad EP' ],
            [ 'IdFinanciador' => 8, 'Descripcion' => 'Sanidad PNP' ],
            [ 'IdFinanciador' => 9, 'Descripcion' => 'Privados' ],
            [ 'IdFinanciador' => 10, 'Descripcion' => 'Otros' ],
            [ 'IdFinanciador' => 11, 'Descripcion' => 'Exonerados' ],
            [ 'IdFinanciador' => 12, 'Descripcion' => 'Tarifa A' ],
            [ 'IdFinanciador' => 13, 'Descripcion' => 'Tarifa B' ],
            [ 'IdFinanciador' => 14, 'Descripcion' => 'Tarifa C' ],
            [ 'IdFinanciador' => 15, 'Descripcion' => 'Tarifa D' ],
            [ 'IdFinanciador' => 16, 'Descripcion' => 'Tarifa E' ],
            [ 'IdFinanciador' => 17, 'Descripcion' => 'Publico' ],
            [ 'IdFinanciador' => 18, 'Descripcion' => 'Área de Economía' ],
        ];
    }
}
