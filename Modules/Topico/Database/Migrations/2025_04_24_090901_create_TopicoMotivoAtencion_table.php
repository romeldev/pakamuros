<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateTopicoMotivoAtencionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('TopicoMotivoAtencion', function (Blueprint $table) {
            $table->id('IdMotivo');
            $table->unsignedBigInteger('IdAtencion');
            $table->string('Motivo')->nullable();
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('TopicoMotivoAtencion');
    }
}
