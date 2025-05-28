<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumRefRecibirReferenciaPacienteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('RefRecibirReferenciaPaciente', function (Blueprint $table) {
            $table->foreignId('IdCuenta')->nullable();
            $table->string('NroReferencia', 20)->nullable();
            $table->text('Trama');
            $table->dateTime('FechaRegistro');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('RefRecibirReferenciaPaciente', function (Blueprint $table) {
            $table->dropColumn('IdCuenta');
            $table->dropColumn('NroReferencia');
            $table->dropColumn('Trama');
            $table->dropColumn('FechaRegistro');
        });
    }
}
