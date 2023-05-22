<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableContenedor extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_contenedor', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_tipo_contenedor');
            $table->unsignedBigInteger('id_marca');
            $table->float('capacidad');
            $table->float('capacidad_produccion');
            $table->string('material');
            $table->string('serie')->nullable();
            $table->string('n_epatrimonial')->nullable();
            $table->unsignedBigInteger('id_tipo_propietario');
            $table->string('n_iden_propietario')->nullable();
            $table->string('nom_propietario');
            $table->date('f_prueba')->nullable();
            $table->string('est_conservacion');
            $table->float('disponibilidad');
            $table->integer('es_origen');
            $table->integer('id_servicio_origen');
            $table->integer('id_servicio_actual');
            $table->string('ubicacion_actual');
            $table->integer('estado');
            $table->text('motivo_baja')->nullable();
            $table->integer('usuario_baja')->nullable();
            $table->date('fecha_baja')->nullable();
            $table->text('observacion')->nullable();
            $table->string('valvula');
            $table->string('regulador');
            $table->string('manometro');
            $table->string('flujometro');
            $table->string('frasco_humidificador');
            $table->string('carro_portable');

            $table->foreign('id_tipo_contenedor')->references('id')->on('ox_tipo_contenedor');
            $table->foreign('id_marca')->references('id')->on('ox_marca');
            $table->foreign('id_tipo_propietario')->references('id')->on('ox_tipo_propietario');
        });

        $contenedor = new \App\Models\Oxigeno\Contenedor();
        $contenedor->fill([
            'id_tipo_contenedor' => 5,
            'id_marca' => 2,
            'capacidad' => 100000,
            'capacidad_produccion' => 0,
            'material' => 'OTRO',
            'serie' => 'R. HOSPITAL 01',
            'id_tipo_propietario' => 1,
            'n_iden_propietario' => '20230089630',
            'nom_propietario' => 'HOSPITAL GENERAL DE JAÉN',
            'est_conservacion' => 'BUENO',
            'disponibilidad' => 0,
            'es_origen'          => 1,
            'id_servicio_origen' => 1276,
            'id_servicio_actual' => 1276,
            'ubicacion_actual'   => 'Almacen de oxígeno',
            'estado'             => 1,
            'valvula'       => 'NO TIENE',
            'regulador'       => 'NO TIENE',
            'manometro'       => 'NO TIENE',
            'flujometro'       => 'NO TIENE',
            'frasco_humidificador'       => 'NO TIENE',
            'carro_portable'       => 'NO TIENE',
        ]);
        $contenedor->save();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_contenedor');
    }
}
