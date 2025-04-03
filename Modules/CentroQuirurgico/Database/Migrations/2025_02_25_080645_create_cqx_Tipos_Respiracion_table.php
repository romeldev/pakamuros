<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxTiposRespiracionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_TiposRespiracion', function (Blueprint $table) {
            $table->id();
            $table->string('Nombre');
        });


        // Insertar datos después de crear la tabla
        DB::table('cqx_TiposRespiracion')->insert([
            ['Nombre' => 'Espontanea'],
            ['Nombre' => 'Asistida'],
            ['Nombre' => 'Controlada'],
            
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_TiposRespiracion');
    }
}
