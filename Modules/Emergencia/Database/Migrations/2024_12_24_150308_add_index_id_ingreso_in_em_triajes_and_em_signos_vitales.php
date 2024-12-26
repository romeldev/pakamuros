<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexIdIngresoInEmTriajesAndEmSignosVitales extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('em_triajes', function (Blueprint $table) {
            $table->index('IdIngreso', 'id_ingreso');
        });

        Schema::table('em_signos_vitales', function (Blueprint $table) {
            $table->index('IdIngreso', 'id_ingreso');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('em_triajes', function (Blueprint $table) {
            $table->dropIndex('id_ingreso');
        });
        Schema::table('em_signos_vitales', function (Blueprint $table) {
            $table->dropIndex('id_ingreso');
        });
    }
}
