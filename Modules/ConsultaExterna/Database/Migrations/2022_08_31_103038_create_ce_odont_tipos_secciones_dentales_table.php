<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\ConsultaExterna\Models\Odonto\TipoSeccionDental;

class CreateCeOdontTiposSeccionesDentalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_tipos_secciones_dentales', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('clave');
            $table->string('descripcion')->nullable();
            $table->boolean('activo')->default(true);
        });

        TipoSeccionDental::insert(
            [
                [
                    'nombre' => 'CARA OCLUSAL A',
                    'clave' => 'oclusal_a',
                ],
                [
                    'nombre' => 'CARA OCLUSAL B',
                    'clave' => 'oclusal_b',
                ],
                [
                    'nombre' => 'CARA OCLUSAL C',
                    'clave' => 'oclusal_c',
                ],
                [
                    'nombre' => 'CARA OCLUSAL D',
                    'clave' => 'oclusal_d',
                ],
                [
                    'nombre' => 'CARA OCLUSAL E',
                    'clave' => 'oclusal_e',
                ],
                [
                    'nombre' => 'CARA SUPERIOR',
                    'clave' => 'cara_superior',
                ],
                [
                    'nombre' => 'CARA INFERIOR',
                    'clave' => 'cara_inferior',
                ],
                [
                    'nombre' => 'CARA DERECHA',
                    'clave' => 'cara_derecha',
                ],
                [
                    'nombre' => 'CARA IZQUIERDA',
                    'clave' => 'cara_izquierda',
                ],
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
        Schema::dropIfExists('ce_odont_tipos_secciones_dentales');
    }
}
