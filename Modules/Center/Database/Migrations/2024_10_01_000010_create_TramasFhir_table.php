<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTramasFhirTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('TramasFhir', function (Blueprint $table) {
            $table->foreignId('IdAtencion')->unique();
            $table->uuid('Uuid')->nullable();
            $table->json('ReqData');
            $table->json('ResData')->nullable();
            $table->integer('Estado');
            $table->string('ResCodigo')->nullable();
            $table->datetime('FechaEnvio', 3)->nullable();
            $table->datetime('FechaRegistro', 3)->nullable();
            $table->datetime('FechaActualiza', 3)->nullable();
            // $table->index('Uuid'); // ya lo establece uuid
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('TramasFhir');
    }
}
