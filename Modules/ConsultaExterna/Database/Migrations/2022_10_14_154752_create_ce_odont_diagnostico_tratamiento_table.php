<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCeOdontDiagnosticoTratamientoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_diagnostico_tratamiento', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tratamiento_id')->nullable()->constrained('ce_odont_tratamientos');
            $table->foreignId('diagnostico_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_odont_diagnostico_tratamiento');
    }
}
