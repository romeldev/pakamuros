<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTramasJsonTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('TramasJson', function (Blueprint $table) {
            $table->foreignId('IdAtencion')->unique();
            $table->uuid('IdCentral')->nullable();
            $table->json('ReqData');
            $table->json('ResData')->nullable();
            $table->integer('Estado');
            $table->string('ResCodigo')->nullable();
            $table->datetime('FechaEnvio', 3)->nullable();
            $table->datetime('FechaRegistro', 3)->nullable();
            $table->datetime('FechaActualiza', 3)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('TramasJson');
    }
}
