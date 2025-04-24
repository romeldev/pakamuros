<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFhirEntityTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('fhir_entity', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type', 50)->nullable();
            $table->string('entity_id', 20)->nullable();
            $table->string('resource_type', 50)->nullable();
            $table->string('resource_id', 20)->nullable();
            $table->json('payload')->nullable();
            $table->json('payload_resources')->nullable();
            $table->string('checksum')->nullable();
            $table->string('sync_status', 50)->default('PENDING'); // PENDING, PROCESSING, SENT, ERROR
            $table->foreignId('last_sync_id')->nullable();
            $table->dateTime('last_modified')->nullable();
            $table->dateTime('deleted_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index(['entity_type']);
            $table->index(['entity_type', 'entity_id']);
            $table->index(['entity_type', 'entity_id', 'resource_type']);

            $table->index(['resource_type']);
            $table->index(['resource_type', 'resource_id']);
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('fhir_entity');
    }
}
