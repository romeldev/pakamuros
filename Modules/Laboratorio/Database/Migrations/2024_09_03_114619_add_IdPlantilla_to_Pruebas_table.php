<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Laboratorio\Models\v1\Prueba;
use Modules\Laboratorio\Models\v1\PruebaPlantilla;

class AddIdPlantillaToPruebasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Pruebas', function (Blueprint $table) {
            $table->unsignedBigInteger('IdPlantilla')->nullable();
            $table->foreign('IdPlantilla')->references('IdPruebaPlantilla')->on('LabPruebaPlantillas');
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
        Schema::table('Pruebas', function (Blueprint $table) {
            $table->dropForeign(['IdPlantilla']);
            $table->dropColumn('IdPlantilla');
        });
    }

    private function data(){
        $plantillas = PruebaPlantilla::get();
        foreach ($plantillas as $row) {
            Prueba::where('clave_p', $row->IdPruebaMigrada)->update(['IdPlantilla' => $row->IdPruebaPlantilla]);
        }
    }
}
