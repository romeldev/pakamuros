<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateSopsEstadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_sops_estados', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion', 100);
            $table->string('color', 10)->nullable();
            $table->string('icon', 50)->nullable();

            $table->timestamps();
        });

        DB::table('cqx_sops_estados')->insert([
            ['descripcion' => 'Pendiente', 'color' => null, 'icon' => null],
            ['descripcion' => 'Programado', 'color' => 'primary', 'icon' => 'mdi mdi-calendar-month'],
            ['descripcion' => 'Completado', 'color' => 'success', 'icon' => 'mdi-check'],
            ['descripcion' => 'RE-Programado', 'color'=> 'warning', 'icon' => 'mdi-alert-outline'],
            ['descripcion' => 'Rechazado', 'color' => 'error', 'icon' => 'mdi-alert-box'],
            ['descripcion' => 'Cancelado', 'color' => 'error', 'icon' => 'mdi-alert-box'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_sops_estados');
    }
}
