<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterMotivoLengthInTopicoMotivoAtencionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('TopicoMotivoAtencion', function (Blueprint $table) {
            $table->string('Motivo', 1000)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('TopicoMotivoAtencion', function (Blueprint $table) {
            $table->string('Motivo')->nullable()->change();
        });
    }
}