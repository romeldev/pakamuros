<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateTurnosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_turnos', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion', 100);
            $table->boolean('sop')->default(true);
            $table->boolean('activo')->default(true);

            $table->timestamps();
        });

        DB::table('cqx_turnos')->insert([
            ['descripcion' => 'EMERGENCIA DIA', 'sop' => true],
            ['descripcion' => 'CE MAÑANA/TARDE', 'sop' => true],
            ['descripcion' => 'URPA MAÑANA', 'sop' => true],
            ['descripcion' => 'EMERGENCIA NOCHE', 'sop' => true],
            ['descripcion' => 'MAÑANA', 'sop' => false],
            ['descripcion' => 'NOCHE', 'sop' => false],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_turnos');
    }
}
