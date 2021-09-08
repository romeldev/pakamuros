<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvEstadosInventario extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_estados_inventario', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
        });
        DB::table('inv_estados_inventario')->insert(
            [
                ['nombre' => 'Registrado'],
                ['nombre' => 'Cerrado'],
                ['nombre' => 'Anulado'],
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inv_estados_inventario');
    }
}
