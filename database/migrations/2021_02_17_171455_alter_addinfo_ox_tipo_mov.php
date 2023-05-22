<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAddinfoOxTipoMov extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $tipoMovimiento = \App\Models\Oxigeno\TipoMovimiento::find(11);
        if(!$tipoMovimiento)
        {
            $dato = ["id" => 11,"tipo" => "C","descripcion" => "AJUSTE", "estado" => 1];
            $model = new \App\Models\Oxigeno\TipoMovimiento();
            $model->fill($dato);
            $model->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //\App\Models\Oxigeno\TipoMovimiento::find(11)->delete();
    }
}
