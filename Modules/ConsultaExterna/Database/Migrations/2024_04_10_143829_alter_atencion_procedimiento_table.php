<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAtencionProcedimientoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {   
        Schema::table('atenciones_procedimientos', function (Blueprint $table) {
            $table->unsignedBigInteger('IdSubclasificacionDx')->nullable();
            $table->string('labConfHIS', 10)->nullable();
            $table->string('labConfHIS2', 10)->nullable();
            $table->string('labConfHIS3', 10)->nullable();
        });
    }

    /**
     * Reverse the migrations.y
     *
     * @return void
     */
    public function down()
    {
        Schema::table('atenciones_procedimientos', function (Blueprint $table) {
            $table->dropColumn('IdSubclasificacionDx');
            $table->dropColumn('labConfHIS');
            $table->dropColumn('labConfHIS2');
            $table->dropColumn('labConfHIS3');
        });
    }
}
