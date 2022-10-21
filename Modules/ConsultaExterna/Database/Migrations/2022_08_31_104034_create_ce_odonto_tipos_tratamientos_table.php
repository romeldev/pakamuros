<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\ConsultaExterna\Models\Odonto\TipoTratamiento;

class CreateCeOdontoTiposTratamientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odonto_tipos_tratamientos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->boolean('estado')->nullable()->default(true);
            $table->string('descripcion')->nullable();
        });
        TipoTratamiento::insert(
            [
                ['nombre' => 'EXAMEN BUCAL'],
                ['nombre' => 'ASESORIA NUTRICIONAL'],
                ['nombre' => 'PROFILAXIS'],
                ['nombre' => 'DESTARTAJE'],
                ['nombre' => 'APLICACIÓN FLUOR GEL'],
                ['nombre' => 'APLICACIÓN FLUOR BARNIZ'],
                ['nombre' => 'SELLANTES'],
                ['nombre' => 'RESTAURACIÓN SIMPLE'],
                ['nombre' => 'RESTAURACIÓN COMPUESTA'],
                ['nombre' => 'EXODONCIA'],
                ['nombre' => 'REHABILITACIÓN PRÓTESICA'],
                ['nombre' => 'RADIOGRAFIA'],
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_odonto_tipos_tratamientos');
    }
}
