<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumTipoActividadInDxCatalogoServicios extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Diagnosticos', function (Blueprint $table) {
            $table->unsignedBigInteger('IdTipoActividad')->nullable();
        });
        Schema::connection('sigh')->table('FactCatalogoServicios', function (Blueprint $table) {
            $table->unsignedBigInteger('IdTipoActividad')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('dx_catalogo_servicios', function (Blueprint $table) {

        });
    }
}
