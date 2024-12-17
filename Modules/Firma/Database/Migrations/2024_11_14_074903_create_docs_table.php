<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDocsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('doc')->create('Docs', function (Blueprint $table) {
            $table->uuid('IdDoc')->primary();
            $table->string('TipoReporte');
            $table->string('IdReporte');
            $table->text('Original')->nullable();
            $table->text('Firmado')->nullable();
            $table->json('Config')->nullable();
            $table->timestamp('CreatedAt', 7)->nullable();
            $table->timestamp('UpdatedAt', 7)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('doc')->dropIfExists('Docs');
    }
}
