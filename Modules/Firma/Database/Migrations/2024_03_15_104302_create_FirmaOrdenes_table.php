<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFirmaOrdenesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('FirmaOrdenes', function (Blueprint $table) {
            $table->id('IdOrden');
            $table->foreignId('IdUsuario');
            $table->datetime('FechaCreacion');
            $table->string('Uuid')->nullable();
            $table->text('Token')->nullable();
            $table->json('Info')->nullable();
            $table->json('Error')->nullable();
            $table->json('Success')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('FirmaOrdenes');
    }
}
