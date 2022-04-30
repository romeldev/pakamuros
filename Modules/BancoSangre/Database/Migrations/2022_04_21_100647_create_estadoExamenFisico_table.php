<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEstadoExamenFisicoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_estadoExamenFisico', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 12)->unique();
            $table->boolean('estado')->default(true);

            $table->timestamps();
        });

        DB::table('bs_estadoExamenFisico')->insert(
            [
                ['nombre' => 'Pendiente'],
                ['nombre' => 'Aprobado'],
                ['nombre' => 'Desaprobado']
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
        Schema::dropIfExists('bs_estadoExamenFisico');
    }
}
