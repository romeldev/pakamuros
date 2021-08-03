<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOxMovimientosContenedorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_movimientos_contenedor', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_motivo');
            $table->unsignedBigInteger('id_contenedor');
            $table->bigInteger('nro_grupo');
            $table->string('serie')->nullable();
            $table->string('nro_documento')->nullable();
            $table->string('tipo_cliente')->nullable();
            $table->unsignedBigInteger('id_atencion')->nullable();
            $table->unsignedBigInteger('id_paciente')->nullable();
            $table->unsignedBigInteger('id_dependencia')->nullable();
            $table->string('cliente')->nullable();
            $table->unsignedBigInteger('id_servicio_origen')->default(1276);
            $table->unsignedBigInteger('id_servicio_destino');
            $table->unsignedBigInteger('id_empleado_registra');
            $table->unsignedBigInteger('id_empleado_transporta')->nullable();
            $table->unsignedBigInteger('id_empleado_recibe')->nullable();
            $table->date('fecha_traslado')->useCurrent();
            $table->time('hora_traslado', 0)->useCurrent();
            $table->dateTime('fecha_reg', 0)->useCurrent();
            $table->text('observacion')->nullable();
        });
        DB::connection('sqlsrv_sigh')->table('ListBarItems')->insert(
            [
                'Texto'       => 'Movimiento de contenedores',
                'Clave'       => 'OXMC',
                'IdListGrupo' => 2004,
                'Indice' => 2,
                'KeyIcon' => 'HistoriaClinica'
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
            ->where('Clave', '=', 'OXMC')->first();
        Schema::dropIfExists('ox_movimientos_contenedor');
    }
}
