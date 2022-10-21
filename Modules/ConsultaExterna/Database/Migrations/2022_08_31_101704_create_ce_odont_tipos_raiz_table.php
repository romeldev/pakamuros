<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\ConsultaExterna\Models\Odonto\TipoRaiz;

class CreateCeOdontTiposRaizTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_tipos_raiz', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('clave');
            $table->boolean('activo')->default(true);
        });
        //insert types of dental roots
        TipoRaiz::insert([
            ['nombre' => 'raiz_tipo_1', 'clave' => 'raiz_tipo_1'],
            ['nombre' => 'raiz_tipo_2', 'clave' => 'raiz_tipo_2'],
            ['nombre' => 'raiz_tipo_2_A', 'clave' => 'raiz_tipo_2_a'],
            ['nombre' => 'raiz_tipo_2_B', 'clave' => 'raiz_tipo_2_b'],
            ['nombre' => 'raiz_tipo_3', 'clave' => 'raiz_tipo_3'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_odont_tipos_raiz');
    }
}
