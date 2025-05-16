<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddLockWebFarmMovimientoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('farmMovimiento', function (Blueprint $table) {
            $table->boolean('LockWeb')->nullable();
        });

        DB::connection('sigh')->table('farmMovimiento')
            ->update(['LockWeb' => 1]);

        Schema::connection('sigh')->table('farmMovimiento', function (Blueprint $table) {
            $table->boolean('LockWeb')->nullable(false)->change();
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
            $table->dropColumn('LockWeb');
        });
    }
}
