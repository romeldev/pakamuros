<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Odonto\Models\EstadoHigiene;

class CreateOdontoEstadosHigieneTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('OdontoEstadosHigiene', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50)->nullable();
            $table->string('rango', 50)->nullable();
            $table->boolean('activo')->default(true);
        });
        EstadoHigiene::insert([
            ['nombre' => 'Buena', 'rango' => '0-0.6'],
            ['nombre' => 'Regular', 'rango' => '0.7-1.8'],
            ['nombre' => 'Mala', 'rango' => '1.9-3'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('OdontoEstadosHigiene');
    }
}
