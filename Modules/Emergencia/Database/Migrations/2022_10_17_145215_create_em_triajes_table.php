<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmTriajesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('em_triajes', function (Blueprint $table) {
            $table->id();
            $table->integer('tipo')->nullable(); // preadmin, atencion, visita
            

            $table->string('presion')->nullable();
            $table->string('temp')->nullable();
            $table->string('peso')->nullable();
            $table->string('talla')->nullable();
            $table->string('pulso')->nullable();
            $table->string('sato2')->nullable();
            $table->string('fc')->nullable();
            $table->string('fr')->nullable();

            $table->foreignId('tipo_servicio_id')->nullable();
            $table->foreignId('servicio_id')->nullable();
            $table->foreignId('origen_id')->nullable();
            $table->foreignId('gravedad_id')->nullable();
            $table->foreignId('empleado_id')->nullable();
            $table->foreignId('servicio_id_envio')->nullable();

            $table->boolean('paciente_nuevo')->nullable();
            $table->foreignId('paciente_id')->nullable();
            $table->foreignId('tipo_edad_id')->nullable();
            $table->integer('edad')->nullable();
            $table->foreignId('sexo_id')->nullable();

            $table->foreignId('anamnesis_id')->nullable();
            $table->foreignId('atencion_id')->nullable();   //atencion
            $table->foreignId('visita_id')->nullable();     //visita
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
        Schema::dropIfExists('em_triajes');
    }
}
