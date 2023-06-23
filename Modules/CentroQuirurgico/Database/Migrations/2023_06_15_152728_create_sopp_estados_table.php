<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateSoppEstadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_sopp_estados', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion', 100);
            $table->string('color', 10)->nullable();
            $table->string('icon', 50)->nullable();
            $table->timestamps();
        });

        DB::table('cqx_sopp_estados')->insert([
            ['descripcion' => 'Programado', 'color' => 'success', 'icon' => 'mdi-calendar'],
            ['descripcion' => 'RE-Programado', 'color' => 'warning', 'icon' => 'mdi-alert'],
            ['descripcion' => 'Cancelado', 'color' => 'error', 'icon' => 'mdi-times']
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_sopp_estados');
    }
}
