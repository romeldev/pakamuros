<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFhirSyncResourcesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fhir_sync_resources', function (Blueprint $table) {
            $table->id();
            $table->string('model_type')->nullable();
            $table->string('model_id')->nullable();
            $table->string('resource_type')->nullable();
            $table->string('resource_id')->nullable();
            $table->json('payload')->nullable();
            $table->string('status')->nullable(); // peding, send, error
            $table->text('error')->nullable();
            $table->dateTime('synced_at')->nullable();
            $table->dateTime('deleted_at')->nullable();
            $table->timestamps();

            $table->index(['model_type']);
            $table->index(['model_type', 'model_id']);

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
        Schema::dropIfExists('fhir_sync_resources');
    }
}
