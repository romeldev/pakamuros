<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterCamasDetalleOxVenTableNullableTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('CamasDetalleOxVen', function (Blueprint $table) {
            $table->unsignedBigInteger('IdCamasConOxigeno')->nullable()->change();
            $table->unsignedBigInteger('IdCamasConVentilador')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('CamasDetalleOxVen', function (Blueprint $table) {
            $table->unsignedBigInteger('IdCamasConOxigeno')->nullable(false)->change();
            $table->unsignedBigInteger('IdCamasConVentilador')->nullable(false)->change();
        });
    }
}
