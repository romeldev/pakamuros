<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFactEstadosValorizacionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('FactEstadosValorizacion', function (Blueprint $table) {
            $table->id('IdEstado');
            $table->string('Descripcion');
            $table->string('Color')->nullable();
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
        Schema::connection('sigh')->dropIfExists('FactEstadosValorizacion');
    }

    public function seed()
    {
        $data = [
            ['IdEstado' => 1, 'Descripcion' => 'Registrado', 'Color' => '#2196F3' ],
            ['IdEstado' => 2, 'Descripcion' => 'Pendiente', 'Color' => '#9E9E9E' ],
            ['IdEstado' => 3, 'Descripcion' => 'Pagado', 'Color' => '#2196F3' ],
            ['IdEstado' => 4, 'Descripcion' => 'Observado', 'Color' => '#F44336'],
        ];

        DB::connection('sigh')->unprepared('SET IDENTITY_INSERT FactEstadosValorizacion ON');
        DB::connection('sigh')->table('FactEstadosValorizacion')->insert($data);
        DB::connection('sigh')->unprepared('SET IDENTITY_INSERT FactEstadosValorizacion OFF');
    }
}
