<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCeOdontDientesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_dientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('odontograma_id')->constrained('ce_odontogramas');
            $table->integer('cuadrante');
            $table->integer('posicion');
            $table->foreignId('tipo_raiz_id')->constrained('ce_odont_tipos_raiz');
            $table->foreignId('tipo_oclusal_id')->constrained('ce_odont_tipos_oclusales');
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
        Schema::dropIfExists('ce_odont_dientes');
    }
}
