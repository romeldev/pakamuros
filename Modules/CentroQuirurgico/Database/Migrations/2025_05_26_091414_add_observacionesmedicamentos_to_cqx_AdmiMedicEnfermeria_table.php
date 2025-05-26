<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddObservacionesmedicamentosToCqxAdmiMedicEnfermeriaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_AdmiMedicEnfermeria', function (Blueprint $table) {
            $table->string('ObservacionesMedicamentos')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_AdmiMedicEnfermeria', function (Blueprint $table) {

        });
    }
}
