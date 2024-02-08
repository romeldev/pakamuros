<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddConsultadoToInterLabDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('InterLabDetalle', function (Blueprint $table) {
            $table->boolean('Consultado')->default(false)->after('idEstado');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('InterLabDetalle', function (Blueprint $table) {
            $table->dropColumn('Consultado');
        });
    }
}
