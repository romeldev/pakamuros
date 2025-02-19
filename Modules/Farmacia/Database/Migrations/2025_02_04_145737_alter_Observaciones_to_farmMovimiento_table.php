<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterObservacionesToFarmMovimientoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('farmMovimiento', function (Blueprint $table) {
            $table->string('Observaciones', 255)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('farmMovimiento', function (Blueprint $table) {
            $table->string('Observaciones', 255)->nullable()->change();
        });
    }
}
