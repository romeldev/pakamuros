<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateArchEstadosBusquedaHcTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('arch_estados_busqueda_hc', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
            $table->string('color', 50)->nullable();
            $table->timestamps();
        });
        DB::table('arch_estados_busqueda_hc')->insert([
            ['nombre' => 'Pendiente', 'color' => 'warning'],
            ['nombre' => 'Encontrado', 'color' => 'success'],
            ['nombre' => 'No Encontrado', 'color' => 'danger'],
            ['nombre' => 'En Proceso', 'color' => 'primary'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('arch_estados_busqueda_hc');
    }
}
