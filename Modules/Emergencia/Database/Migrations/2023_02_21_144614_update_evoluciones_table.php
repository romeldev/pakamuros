<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateEvolucionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('evoluciones', function (Blueprint $table) {
            $table->text('Motivo')->nullable();
            $table->text('TiempoEnfermedad')->nullable();
            $table->text('Relato')->nullable();
            $table->text('Antecedentes')->nullable();
            $table->integer('Secuencia')->nullable();
            $table->text('Prescripcion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('evoluciones', function (Blueprint $table) {
            $table->dropColumn('Motivo');
            $table->dropColumn('TiempoEnfermedad');
            $table->dropColumn('Relato');
            $table->dropColumn('Antecedentes');
            $table->dropColumn('Secuencia');
            $table->dropColumn('Prescripcion');
        });
    }
}
