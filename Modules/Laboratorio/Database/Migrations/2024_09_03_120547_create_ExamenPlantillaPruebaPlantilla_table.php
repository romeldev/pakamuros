<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\Laboratorio\Models\v1\PruebaPlantilla;

class CreateExamenPlantillaPruebaPlantillaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('LabExamenPlantillaPruebaPlantilla');
        Schema::create('LabExamenPlantillaPruebaPlantilla', function (Blueprint $table) {
            $table->foreignId('IdExamenPlantilla')->constrained('ExamenPlantillas', 'IdExamenPlantilla');
            $table->foreignId('IdPruebaPlantilla')->constrained('LabPruebaPlantillas', 'IdPruebaPlantilla');
            $table->integer('Orden');
        });
        $this->data();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('LabExamenPlantillaPruebaPlantilla');
    }

    private function data(){
        $relations = DB::table('ExamenPlantillaPrueba')->get();
        foreach ($relations as $relation) {
            $plantilla = PruebaPlantilla::where('IdPruebaMigrada', $relation->IdPrueba)->first();
            if ($plantilla) {
                DB::table('LabExamenPlantillaPruebaPlantilla')->insert([
                    'IdExamenPlantilla' => $relation->IdExamenPlantilla,
                    'IdPruebaPlantilla' => $plantilla->IdPruebaPlantilla,
                    'Orden' => $relation->IdExamenPlantillaPrueba ?? 0,
                ]);
            }
        }
    }
}
