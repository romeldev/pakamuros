<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateArchCitasAsignadasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('arch_citas_asignadas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cita_id');
            $table->unsignedBigInteger('atencion_id');
            $table->unsignedBigInteger('atencion_cuenta_id');
            $table->unsignedBigInteger('paciente_id');
            $table->unsignedBigInteger('medico_id');
            $table->unsignedBigInteger('especialidad_id');
            $table->unsignedBigInteger('servicio_id');
            $table->unsignedBigInteger('empleado_id')->nullable();
            $table->unsignedBigInteger('hc');
            $table->string('digito_hc',2);
            $table->foreignId('estado_busqueda_id')->constrained('arch_estados_busqueda_hc')->default(1);
            $table->foreignId('gestion_id')->nullable()->constrained('arch_gestiones');
            $table->foreignId('motivo_hc_no_ubicada_id')->nullable()->constrained('arch_motivos_hc_no_ubicada');
            $table->string('observacion')->nullable();
            $table->dateTime('fecha_cita');
            $table->time('hora_cita');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('arch_citas_asignadas');
    }
}
