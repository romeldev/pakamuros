<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColGenerarNuevoIngresoToEvoluciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('evoluciones', function (Blueprint $table) {
            if (!Schema::hasColumn('evoluciones', 'Tratamientos')) {
                $table->boolean('GeneraNuevoIngreso')->default(false);
            }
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
            if (Schema::hasColumn('evoluciones', 'GeneraNuevoIngreso')) {
                $table->dropColumn('GeneraNuevoIngreso');
            }
        });
    }
}
