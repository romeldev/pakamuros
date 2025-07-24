<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSusaludAcreditacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('SUSALUD_ACREDITACIONES', function (Blueprint $table) {
            $table->id('ID');
            $table->string('TIPO');
            $table->string('PRIORIDAD');

            $table->string('CO_ASEGURADORA')->nullable();
            $table->date('FECHA_ATENCION')->nullable();
            $table->date('FECHA_AUTORIZACION')->nullable();
            $table->foreignId('ID_PACIENTE')->nullable();

            $table->string('ID_TIPO_DOCUMENTO')->nullable();
            $table->string('NRO_DOCUMENTO')->nullable();
            $table->string('APELLIDO_PATERNO')->nullable();
            $table->string('APELLIDO_MATERNO')->nullable();
            $table->string('NOMBRES')->nullable();

            $table->string('CO_AFILIACION')->nullable();
            $table->string('HORA_AUTORIZACION')->nullable();
            $table->string('NRO_AUTORIZACION')->nullable();

            $table->foreignId('ID_TRANSACCION')->nullable()->constrained('SUSALUD_TRANSACCIONES', 'ID')->nullOnDelete();
            $table->foreignId('ID_REGISTRADOR')->nullable();
            $table->json('REQ_SOL')->nullable();
            $table->string('ESTADO')->nullable();
            $table->text('ESTADO_MENSAJE')->nullable();
            $table->timestamp('CREATED_AT', 7)->nullable();
            $table->timestamp('UPDATED_AT', 7)->nullable();

            $table->text('APELLIDOS_NOMBRES')->nullable();
            
            // create index
            $table->index(['CO_ASEGURADORA', 'FECHA_ATENCION', 'ID_PACIENTE' ]);
            $table->index(['CO_ASEGURADORA', 'FECHA_AUTORIZACION', 'ID_PACIENTE' ]);
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('SUSALUD_ACREDITACIONES');
    }
}
