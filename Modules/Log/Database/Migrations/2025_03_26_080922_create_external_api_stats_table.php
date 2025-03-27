<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExternalApiStatsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('external_api_stats', function (Blueprint $table) {
            $table->id();
            $table->string('service_name'); // reniec, sis, migraciones
            $table->string('query_type')->nullable(); // validate_document, check_affiliation, etc
            $table->string('document_number')->nullable();
            $table->json('search_params')->nullable();
            $table->boolean('was_successful')->default(false);
            $table->string('response_code')->nullable()->nullable();
            $table->text('error_message')->nullable()->nullable();
            $table->timestamp('requested_at', 7);

            // ✅ Indexes for filtering and grouping
            $table->index('requested_at'); // group by time
            $table->index('service_name'); // filter by service
            $table->index(['service_name', 'requested_at']); // combined stats
            $table->index('was_successful'); // success/fail ratio
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('external_api_stats');
    }
}
