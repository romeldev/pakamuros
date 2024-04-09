<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFechaRegistroToEmIngresos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('em_ingresos', function (Blueprint $table) {
            $table->datetime('FechaRegistro')->nullable();
        });

        //copiar la la columna FechaCreacion a FechaRegistro
        \DB::statement('UPDATE em_ingresos SET FechaRegistro = FechaCreacion');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('em_ingresos', function (Blueprint $table) {
            $table->dropColumn('FechaRegistro');
        });
    }
}
