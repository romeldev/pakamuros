<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHospDiagnosticoOrdenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hosp_diagnostico_orden', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('diagnostico_id')->unsigned();
            $table->foreignId('orden_id')->constrained('hosp_ordenes');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hosp_diagnostico_orden');
    }
}
