<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFirmasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('doc')->create('Firmas', function (Blueprint $table) {
            $table->uuid('IdFirma')->primary();
            $table->uuid('IdDoc');
            $table->foreignId('IdEmpleado');
            $table->json('EmpleadoInfo');
            $table->json('Info')->nullable();
            $table->foreign('IdDoc')->references('IdDoc')->on('Docs')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('doc')->dropIfExists('Firmas');
    }
}
