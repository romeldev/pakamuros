<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddUsaModuloOdontologicoToServiciosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::connection('sigh')->hasColumn('Servicios', 'UsaModuloOdontologico')) {
            Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
                $table->integer('UsaModuloOdontologico')->default(false);
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            $table->dropColumn('UsaModuloOdontologico');
        });
    }
}
