<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddLockToFacturacionBienesDevoluciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('FacturacionBienesDevoluciones', function (Blueprint $table) {
            $table->boolean('LockWeb')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('FacturacionBienesDevoluciones', function (Blueprint $table) {
            $table->dropColumn('LockWeb');
        });
    }
}
