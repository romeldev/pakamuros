<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOxPrescripcionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_prescripciones', function (Blueprint $table) {
            // Datos generales
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_empleado_prescribe');
            $table->unsignedBigInteger('id_empleado_apertura');
            $table->unsignedBigInteger('id_empleado_cierre')->nullable();
            $table->unsignedBigInteger('id_paciente');
            $table->unsignedBigInteger('id_atencion');
            $table->unsignedBigInteger('id_estado')->default(1);
            $table->float('cantidad');
            $table->date('fecha_apertura');
            $table->time('hora_apertura');
            $table->date('fecha_last_cal')->nullable();
            $table->time('hora_last_cal')->nullable();
            $table->date('fecha_cierre')->nullable();
            $table->time('hora_cierre')->nullable();
            $table->string('receta')->nullable();
            $table->dateTime('fecha_reg',0)->useCurrent();
            $table->enum('tipo_flujo_contenedor', ['RED', 'CILINDRO'])->default('RED');

            $table->foreign('id_estado')->references('id')->on('ox_prescripcion_estados');
        });
        DB::connection('sqlsrv_sigh')->table('ListBarItems')->insert(
            [
                'Texto'       => 'Prescripciones',
                'Clave'       => 'OXPRESC',
                'IdListGrupo' => 2004,
                'Indice' => 7,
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
        Schema::dropIfExists('ox_prescripciones');
    }
}
