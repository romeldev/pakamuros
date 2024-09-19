<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddIdPruebaPlantillaToCargaFuaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('CargaFua', function (Blueprint $table) {
            $table->bigInteger('IdPruebaPlantilla')->nullable()->after('IdExamenPlantilla');
            $table->foreign('IdPruebaPlantilla')->references('IdPruebaPlantilla')->on('LabPruebaPlantillas');
        });

        DB::statement("UPDATE CargaFua
                        SET CargaFua.IdPruebaPlantilla = pp.IdPruebaPlantilla
                        FROM CargaFua
                        INNER JOIN LabPruebaPlantillas AS pp
                            ON pp.IdPruebaMigrada = CargaFua.IdPrueba");

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('CargaFua', function (Blueprint $table) {
            $table->dropForeign(['IdPruebaPlantilla']);
            $table->dropColumn('IdPruebaPlantilla');
        });
    }
}
