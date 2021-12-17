<?php

use App\Models\Configuracion\SubModulo;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSolicitudTable extends Migration
{
    protected $mod = 'soporte';
    protected $sub_mod = 'solicitud';
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('so_solicitud', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('empleado_id');
            $table->unsignedBigInteger('estado_id')->default(1);
            $table->unsignedBigInteger('motivo_id');
            $table->unsignedBigInteger('paciente_id')->nullable();
            $table->unsignedBigInteger('paciente_hc')->nullable();
            $table->unsignedBigInteger('tipo_justificacion_id')->nullable();
            $table->string('justificacion')->nullable();

            $table->string('descripcion')->nullable();

            $table->timestamps();
            $table->foreign('estado_id')->references('id')->on('so_estados_solicitud');
            $table->foreign('motivo_id')->references('id')->on('so_motivos_solicitud');
        });
        SubModulo::newSubModFroConfigKey($this->mod, $this->sub_mod, "Solicitudes",3);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('so_solicitud');
        SubModulo::deleteSubModulo(null,$this->mod, $this->sub_mod);
    }
}
