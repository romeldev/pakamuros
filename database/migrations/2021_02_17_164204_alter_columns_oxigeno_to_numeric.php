<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterColumnsOxigenoToNumeric extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ox_contenedor', function (Blueprint $table) {
            $table->decimal('capacidad', 10, 2)->change();
            $table->decimal('capacidad_produccion', 10, 2)->change();
            $table->decimal('disponibilidad', 10, 2)->change();
        });

        Schema::table('ox_movimiento', function (Blueprint $table) {
            $table->decimal('cantidad', 10, 2)->change();
            $table->decimal('saldo', 10, 2)->nullable()->change();
        });

        Schema::table('ox_produccion', function (Blueprint $table) {
            $table->decimal('cantidad_llenado', 10, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ox_contenedor', function (Blueprint $table) {
            $table->float('capacidad')->change();
            $table->float('capacidad_produccion')->change();
            $table->float('disponibilidad')->change();
        });

        Schema::table('ox_movimiento', function (Blueprint $table) {
            $table->float('cantidad')->change();
            $table->float('saldo')->nullable()->change();
        });

        Schema::table('ox_produccion', function (Blueprint $table) {
            $table->float('cantidad_llenado')->change();
        });
    }
}
