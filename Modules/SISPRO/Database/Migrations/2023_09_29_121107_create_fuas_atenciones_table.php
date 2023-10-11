<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuasAtencionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('fuas_atenciones', function (Blueprint $table) {
            $table->foreignId('IdFua')->constrained('fuas', 'IdFua');
            $table->foreignId('IdAtencion');

            $table->primary(['IdFua', 'IdAtencion']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('fuas_atenciones');
    }
}
