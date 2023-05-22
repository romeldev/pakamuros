<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Rehabilitacion\Database\Seeders\ProcedimientoTableSeeder;

class CreateRehProcedimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reh_procedimientos', function (Blueprint $table) {
            $table->id('IdProcedimiento');
            $table->foreignId('IdTerapia')->constrained('reh_terapias', 'IdTerapia');
            $table->text('Descripcion');
            $table->string('Codigo');
        });
        (new ProcedimientoTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reh_procedimientos');
    }
}
