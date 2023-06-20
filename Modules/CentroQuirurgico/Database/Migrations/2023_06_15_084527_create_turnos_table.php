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
            ['descripcion' => 'EMERGENCIA DIA'],
            ['descripcion' => 'CE MAÑANA/TARDE'],
            ['descripcion' => 'URPA MAÑANA'],
            ['descripcion' => 'EMERGENCIA NOCHE']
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
