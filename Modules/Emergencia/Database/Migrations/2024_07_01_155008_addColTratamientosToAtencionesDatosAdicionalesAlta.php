<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColTratamientosToAtencionesDatosAdicionalesAlta extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('AtencionesDatosAdicionalesAlta', function (Blueprint $table) {
            if (!Schema::hasColumn('AtencionesDatosAdicionalesAlta', 'Tratamientos')) {
                $table->text('Tratamientos')->nullable();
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
        Schema::connection('sigh')->table('AtencionesDatosAdicionalesAlta', function (Blueprint $table) {
            if (Schema::hasColumn('AtencionesDatosAdicionalesAlta', 'Tratamientos')) {
                $table->dropColumn('Tratamientos');
            }
        });
    }
}
