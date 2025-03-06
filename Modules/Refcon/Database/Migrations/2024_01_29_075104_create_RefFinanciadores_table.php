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
            $table->string('Codigo', 2);
            $table->string('Descripcion');
            $table->primary('Codigo');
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
        // DB::unprepared('SET IDENTITY_INSERT RefFinanciadores ON');
        DB::table('RefFinanciadores')->insert($this->data());
        // DB::unprepared('SET IDENTITY_INSERT RefFinanciadores OFF');
    }

    public function data()
    {
        return [
            [ 'Codigo' => 1, 'Descripcion' => 'Usuario' ],
            [ 'Codigo' => 2, 'Descripcion' => 'SIS' ],
            [ 'Codigo' => 3, 'Descripcion' => 'Essalud' ],
            [ 'Codigo' => 4, 'Descripcion' => 'SOAT' ],
            [ 'Codigo' => 5, 'Descripcion' => 'FAP' ],
            [ 'Codigo' => 6, 'Descripcion' => 'Sanidad Naval' ],
            [ 'Codigo' => 7, 'Descripcion' => 'Sanidad EP' ],
            [ 'Codigo' => 8, 'Descripcion' => 'Sanidad PNP' ],
            [ 'Codigo' => 9, 'Descripcion' => 'Privados' ],
            [ 'Codigo' => 10, 'Descripcion' => 'Otros' ],
            [ 'Codigo' => 11, 'Descripcion' => 'Exonerados' ],
            [ 'Codigo' => 12, 'Descripcion' => 'Tarifa A' ],
            [ 'Codigo' => 13, 'Descripcion' => 'Tarifa B' ],
            [ 'Codigo' => 14, 'Descripcion' => 'Tarifa C' ],
            [ 'Codigo' => 15, 'Descripcion' => 'Tarifa D' ],
            [ 'Codigo' => 16, 'Descripcion' => 'Tarifa E' ],
            [ 'Codigo' => 17, 'Descripcion' => 'Publico' ],
            [ 'Codigo' => 18, 'Descripcion' => 'Área de Economía' ],
        ];
    }
}
