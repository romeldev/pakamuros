<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuasObservacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('fuas_observaciones', function (Blueprint $table) {
            $table->id('IdObservacion');
            $table->foreignId('IdFua')->constrained('fuas', 'IdFua')->onDelete('cascade');
            $table->datetime('Fecha');
            $table->text('Descripcion')->nullable();
            $table->string('IdUsuario')->nullable();
            $table->string('Tipo')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('fuas_observaciones');
    }
}
