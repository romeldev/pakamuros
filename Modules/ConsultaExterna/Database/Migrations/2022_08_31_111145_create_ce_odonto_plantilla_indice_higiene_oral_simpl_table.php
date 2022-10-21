<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\ConsultaExterna\Models\Odonto\PlantillaIndHigOralSimp;

class CreateCeOdontoPlantillaIndiceHigieneOralSimplTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_plantilla_indice_higiene_oral_simpl', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('plantilla_nro');
            $table->string('pieza');
            $table->string('tipo_pieza', 1);
        });

        PlantillaIndHigOralSimp::insert([
            ['plantilla_nro' => 1, 'pieza' => '5.5(V)', 'tipo_pieza' => 'D'],
            ['plantilla_nro' => 1, 'pieza' => '5.1(V)', 'tipo_pieza' => 'D'],
            ['plantilla_nro' => 1, 'pieza' => '6.5(V)', 'tipo_pieza' => 'D'],
            ['plantilla_nro' => 1, 'pieza' => '7.5(V)', 'tipo_pieza' => 'D'],
            ['plantilla_nro' => 1, 'pieza' => '7.1(V)', 'tipo_pieza' => 'D'],
            ['plantilla_nro' => 1, 'pieza' => '8.5(V)', 'tipo_pieza' => 'D'],
            ['plantilla_nro' => 1, 'pieza' => '1.6(V)', 'tipo_pieza' => 'P'],
            ['plantilla_nro' => 1, 'pieza' => '1.1(V)', 'tipo_pieza' => 'P'],
            ['plantilla_nro' => 1, 'pieza' => '2.6(V)', 'tipo_pieza' => 'P'],
            ['plantilla_nro' => 1, 'pieza' => '3.6(V)', 'tipo_pieza' => 'P'],
            ['plantilla_nro' => 1, 'pieza' => '3.1(V)', 'tipo_pieza' => 'P'],
            ['plantilla_nro' => 1, 'pieza' => '4.6(V)', 'tipo_pieza' => 'P'],

            ['plantilla_nro' => 2, 'pieza' => '5.5(V)', 'tipo_pieza' => 'D'],
            ['plantilla_nro' => 2, 'pieza' => '5.1(V)', 'tipo_pieza' => 'D'],
            ['plantilla_nro' => 2, 'pieza' => '6.5(V)', 'tipo_pieza' => 'D'],
            ['plantilla_nro' => 2, 'pieza' => '7.5(L)', 'tipo_pieza' => 'D'],
            ['plantilla_nro' => 2, 'pieza' => '7.1(V)', 'tipo_pieza' => 'D'],
            ['plantilla_nro' => 2, 'pieza' => '8.5(L)', 'tipo_pieza' => 'D'],
            ['plantilla_nro' => 2, 'pieza' => '1.6(V)', 'tipo_pieza' => 'P'],
            ['plantilla_nro' => 2, 'pieza' => '1.1(V)', 'tipo_pieza' => 'P'],
            ['plantilla_nro' => 2, 'pieza' => '2.6(V)', 'tipo_pieza' => 'P'],
            ['plantilla_nro' => 2, 'pieza' => '3.6(L)', 'tipo_pieza' => 'P'],
            ['plantilla_nro' => 2, 'pieza' => '3.1(V)', 'tipo_pieza' => 'P'],
            ['plantilla_nro' => 2, 'pieza' => '4.6(L)', 'tipo_pieza' => 'P'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_odont_plantilla_indice_higiene_oral_simpl');
    }
}
