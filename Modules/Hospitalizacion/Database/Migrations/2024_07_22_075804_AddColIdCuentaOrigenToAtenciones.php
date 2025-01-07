<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColIdCuentaOrigenToAtenciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Atenciones', function (Blueprint $table) {
            $table->integer('IdCuentaOrigen')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Atenciones', function (Blueprint $table) {
            $table->dropColumn('IdCuentaOrigen');
        });
    }
}
