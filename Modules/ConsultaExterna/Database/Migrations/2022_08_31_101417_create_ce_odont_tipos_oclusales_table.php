<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\ConsultaExterna\Models\Odonto\TipoOclusal;

class CreateCeOdontTiposOclusalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_tipos_oclusales', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('clave');
            $table->boolean('activo')->default(true);
        });
        TipoOclusal::insert([
            ['nombre' => 'oclusal_tipo_2_A', 'clave' => 'oclusal_tipo_1d1m'],
            ['nombre' => 'oclusal_tipo_2_B', 'clave' => 'oclusal_tipo_1v1p'],
            ['nombre' => 'oclusal_tipo_3', 'clave' => 'oclusal_tipo_2v1p'],
            ['nombre' => 'oclusal_tipo_4', 'clave' => 'oclusal_tipo_4'],
            ['nombre' => 'oclusal_tipo_5_A', 'clave' => 'oclusal_tipo_5_2v3p'],
            ['nombre' => 'oclusal_tipo_5_B', 'clave' => 'oclusal_tipo_5_1d_2v2P'],
            ['nombre' => 'oclusal_tipo_5_B', 'clave' => 'oclusal_tipo_5_2v2P_1m'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_odont_tipos_oclusales');
    }
}
