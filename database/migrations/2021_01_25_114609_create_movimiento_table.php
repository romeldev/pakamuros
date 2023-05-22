<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMovimientoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_movimiento', function (Blueprint $table) {

            // Datos generales
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_tipo_movimiento');
            $table->float('cantidad');
            $table->float('saldo')->nullable();
            $table->unsignedBigInteger('id_contenedor');
            $table->unsignedBigInteger('id_servicio_actual')->nullable();
            $table->string('ubicacion_actual')->nullable();
            $table->unsignedBigInteger('id_servicio_anterior')->nullable();
            $table->string('ubicacion_anterior')->nullable();


            $table->string('receta')->nullable();
            $table->string('comprobante')->nullable();
            $table->string('guia_sismed')->nullable();
            $table->string('guia_siga')->nullable();
            $table->string('guia_remision')->nullable();
            $table->string('orden_compra')->nullable();
            $table->string('ppa')->nullable();
            $table->integer('guia_produccion')->nullable();
            $table->string('tipo_destino')->nullable();
            $table->date('fecha');
            $table->time('hora');
            $table->text('observacion')->nullable();
            $table->date('fecha_baja')->nullable();
            $table->date('fecha_devolucion')->nullable();

            $table->foreign('id_tipo_movimiento')->references('id')->on('ox_tipo_movimiento');
            $table->foreign('id_contenedor')->references('id')->on('ox_contenedor');


            // Datos aplicables para consumo
            $table->unsignedBigInteger('id_tipo_receta')->nullable();
            $table->unsignedBigInteger('id_carta_garantia')->nullable();

            $table->integer('registra_carta')->nullable();
            $table->string('cmp_medico')->nullable();
            $table->string('nom_medico')->nullable();
            $table->string('cod_cie10')->nullable();
            $table->string('des_cie10')->nullable();
            $table->string('n_iden_propietario')->nullable();
            $table->unsignedBigInteger('id_tipo_propietario')->nullable();
            $table->string('nom_propietario')->nullable();
            $table->enum('estado', ['ACTIVO', 'DEVOLUCIÓN', 'BAJA'])->default('ACTIVO');

            $table->foreign('id_tipo_receta')->references('id')->on('ox_tipo_receta');
            $table->foreign('id_carta_garantia')->references('id')->on('ox_carta_garantia');
            $table->foreign('id_tipo_propietario')->references('id')->on('ox_tipo_propietario');

            // Datos aplicables a ingreso
            $table->unsignedBigInteger('mover_origen')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_movimiento');
    }
}
