<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterCqxSolicitudSalaOperacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_solicitud_sala_operaciones', function (Blueprint $table) {
            $table->integer('IdSiaSis')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_solicitud_sala_operaciones', function (Blueprint $table) {
            $table->integer('IdSiaSis')->nullable(false)->change();
        });
    }
}
