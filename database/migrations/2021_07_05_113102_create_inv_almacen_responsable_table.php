<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvAlmacenResponsableTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_almacen_responsable', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_almacen');
            $table->unsignedBigInteger('id_empleado');
            $table->foreign('id_almacen')->references('id')->on('inv_almacenes');
        });
        $id = 2006;
        DB::connection('sqlsrv_sigh')->table('ListBarItems')->insert(
            [
                'Texto'       => 'Encargado Almacen',
                'Clave'       => 'INVGENALMRES',
                'IdListGrupo' =>  $id,
                'Indice'      =>  1,
                'KeyIcon'     => 'HistoriaClinica'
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
        $item = DB::connection('sqlsrv_sigh')->table('ListBarItems')
            ->where('Clave', '=', 'INVGENALMRES')->first();

        DB::connection('sqlsrv_sigh')->table('RolesItems')
            ->where('IdListItem', '=', $item->IdListItem)->delete();

        DB::connection('sqlsrv_sigh')->table('ListBarItems')
            ->where('Clave', '=', 'INVGENALMRES')->delete();
        Schema::dropIfExists('inv_almacen_responsable');
        Schema::dropIfExists('inv_almacen_responsable');
    }
}
