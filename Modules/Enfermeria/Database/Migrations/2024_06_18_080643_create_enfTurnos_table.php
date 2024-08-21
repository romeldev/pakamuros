<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfTurnosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enfTurnos', function (Blueprint $table) {
            $table->id();
            $table->string('Codigo');
            $table->string('Descripcion');
            $table->string('Inicio');
            $table->string('Fin');
        });


        DB::table('enfTurnos')->insert($this->data());
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enfTurnos');
    }

    public function data()
    {
        return [
            ['Codigo' => 'M', 'Descripcion' => 'Mañana', 'Inicio' => '00:00', 'Fin' => '11:59'],    // 12 horas
            ['Codigo' => 'T', 'Descripcion' => 'Tarde', 'Inicio' => '12:00', 'Fin' => '17:59'],     // 6 horas
            ['Codigo' => 'N', 'Descripcion' => 'Noche', 'Inicio' => '18:00', 'Fin' => '23:59'],     // 6 horas
        ];
    }
}
