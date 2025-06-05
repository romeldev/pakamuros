<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeleteColumRefRecibirCitaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('RefRecibirCita', function (Blueprint $table) {
            $table->dropColumn('IdEmpleadoMedico');
            $table->dropColumn('IdEmpleadoRegistra');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('RefRecibirCita', function (Blueprint $table) {
            $table->foreignId('IdEmpleadoMedico')->nullable();
            $table->foreignId('IdEmpleadoRegistra')->nullable();
        });
    }
}
