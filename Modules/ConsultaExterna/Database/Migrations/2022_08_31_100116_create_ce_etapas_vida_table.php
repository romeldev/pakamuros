<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\ConsultaExterna\Models\Odonto\EtapaVida;

class CreateCeEtapasVidaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_etapas_vida', function (Blueprint $table) {
            $table->id();
            $table->boolean('activo')->default(true);
            $table->string('nombre');
        });

        EtapaVida::insert([
            ['nombre' => 'Niño'],
            ['nombre' => 'Adolescente'],
            ['nombre' => 'Adulto'],
            ['nombre' => 'Adulto mayor'],
            ['nombre' => 'Gestante']
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_etapas_vida');
    }
}
