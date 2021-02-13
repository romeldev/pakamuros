<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAreaLaboratorioToExamenPlantillaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ExamenPlantillas', function (Blueprint $table) {
            $table->bigInteger('IdAreaLaboratorio')->nullable();

            $table->foreign('IdAreaLaboratorio')->references('IdAreaLaboratorio')->on('AreasLaboratorio');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ExamenPlantillas', function (Blueprint $table) {
            $table->dropForeign(['IdAreaLaboratorio']);
            $table->dropColumn('IdAreaLaboratorio');
        });
    }
}
