<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\RptTipoIndicador;

class CreateRptTiposIndicadoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RptTiposIndicadores', function (Blueprint $table) {
            $table->id('IdTipoIndicador');
            $table->string('Descripcion');
        });
        RptTipoIndicador::insert([
            ['Descripcion' => 'PRODUCTIVIDAD'],
            ['Descripcion' => 'EFICIENCIA'],
            ['Descripcion' => 'CALIDAD'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RptTiposIndicadores');
    }
}
