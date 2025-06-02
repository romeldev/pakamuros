<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFhirSyncsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('FhirSyncs', function (Blueprint $table) {
            $table->id();
            $table->string('res_type'); // tipo de recurso FHIR, por ejemplo: Patient, Observation, Encounter
            $table->string('res_id')->nullable(); // id del recurso en el servidor FHIR
            $table->string('entity_type'); // entidad de base de datos por ejemplo: paciente, atencion, diagnostio
            $table->string('entity_id'); // id de la entidad en base de datos
            $table->string('status'); // pending, success, failed
            $table->text('error')->nullable();
            $table->timestamp('last_attempt_at')->nullable();
            
            $table->integer('res_version_id')->nullable();
            $table->dateTime('res_last_modified', 7)->nullable();
            $table->foreignId('server_id')->constrained('FhirServers');

            $table->timestamps(7);         
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('FhirSyncs');
    }
}
