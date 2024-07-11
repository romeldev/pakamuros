<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPacienteExtToFarmPreVentaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('farmPreVenta', function (Blueprint $table) {
            $table->string('DocIdentidadExt')->nullable();
            $table->string('PacienteExt')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('farmPreVenta', function (Blueprint $table) {
            $table->dropColumn('DocIdentidadExt');
            $table->dropColumn('PacienteExt');
        });
    }
}
