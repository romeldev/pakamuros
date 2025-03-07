<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRupturaAdcripcionNullableInServicios extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            $table->boolean('RupturaAdscripcion')->nullable()->default(false)->change();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            $table->boolean('RupturaAdscripcion')->default(false)->change();
        });
    }
}
