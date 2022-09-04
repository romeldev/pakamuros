<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCeOdontSeccionesDentalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_secciones_dentales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_seccion_id')->constrained('ce_odont_tipos_secciones_dentales');
            $table->foreignId('diente_id')->constrained('ce_odont_dientes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_odont_secciones');
    }
}
