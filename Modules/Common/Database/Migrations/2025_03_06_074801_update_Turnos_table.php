<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTurnosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Turnos', function (Blueprint $table) {
            $table->boolean('Laboral')->default(true); // indica si se trabaja o no. Ejm: no se trabaja (Feriado, Cumpleaños, FinDeSemana[ejm: domingo])
            $table->string('Leyenda')->nullable();
            $table->string('Color')->nullable();
            $table->string('Icono')->nullable();
            $table->text('Info')->nullable(); // explicar la funcionalidad del turno
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Turnos', function (Blueprint $table) {
            $table->dropColumn('Laboral');
            $table->dropColumn('Leyenda');
            $table->dropColumn('Color');
            $table->dropColumn('Icono');
            $table->dropColumn('Info');
        });
    }
}
