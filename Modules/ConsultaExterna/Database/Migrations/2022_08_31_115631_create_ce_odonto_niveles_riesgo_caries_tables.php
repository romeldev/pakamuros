<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\ConsultaExterna\Models\Odonto\NivelRiesgoCaries;

class CreateCeOdontoNivelesRiesgoCariesTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_niveles_riesgo_caries', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50)->nullable();
            $table->boolean('activo')->default(true);
        });
        NivelRiesgoCaries::insert([
            ['nombre' => 'Bajo'],
            ['nombre' => 'Moderado'],
            ['nombre' => 'Alto'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_odont_niveles_riesgo_caries');
    }
}
