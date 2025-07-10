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
            $table->string('NRO_AUTORIZACION');
            $table->string('ID_TIPO_DOCUMENTO')->nullable();
            $table->string('NUMERO_DOCUMENTO')->nullable();
            $table->string('APELLIDO_PATERNO')->nullable();
            $table->string('APELLIDO_MATERNO')->nullable();
            $table->string('NOMBRES')->nullable();
            $table->string('CO_IAFAS');
            $table->string('CO_AFILIACION');
            $table->foreignId('ID_PACIENTE')->nullable();
            $table->foreignId('ID_TRANSACTION')->nullable()->constrained('SUSALUD_TRANSACTIONS', 'ID')->nullOnDelete();
            $table->foreignId('ID_REGISTRADOR')->nullable();
            $table->json('REQ_META')->nullable();
            $table->timestamp('CREATED_AT', 7)->nullable();
            $table->timestamp('UPDATED_AT', 7)->nullable();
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
