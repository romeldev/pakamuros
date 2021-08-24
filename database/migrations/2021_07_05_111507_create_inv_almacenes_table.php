<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvAlmacenesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_almacenes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->boolean('estado')->default(true);
            $table->unsignedBigInteger('id_centro_costo');
            $table->unsignedBigInteger('id_empleado');
            $table->dateTime('fecha_reg', 0)->useCurrent();
            $table->dateTime('fecha_act')->nullable();

            $table->foreign('id_centro_costo')->references('id')->on('inv_centros_costo');
        });
        $id = 2006;
        DB::connection('sqlsrv_sigh')->table('ListBarGrupos')->insertGetId(
            [
                'IdListGrupo' =>  $id,
                'Texto'       => 'Inventario',
                'Clave'       => 'INVGEN',
                'Indice'      => 30
            ]
        );
        DB::connection('sqlsrv_sigh')->table('ListBarItems')->insert(
            [
                'Texto'       => 'Almacen',
                'Clave'       => 'INVGENALM',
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
        $id = 2006;

        $item = DB::connection('sqlsrv_sigh')->table('ListBarItems')
            ->where('Clave', '=', 'INVGENALM')->first();

        if ($item != null) {
            DB::connection('sqlsrv_sigh')->table('RolesItems')
            ->where('IdListItem', '=', $item->IdListItem)->delete();
        }


        DB::connection('sqlsrv_sigh')->table('ListBarItems')
            ->where('IdListGrupo', '=', $id)->delete();
        DB::connection('sqlsrv_sigh')->table('ListBarGrupos')
            ->where('IdListGrupo', '=', $id)->delete();
        Schema::dropIfExists('inv_almacenes');
    }
}
