<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterColCondicionMaternaNullInAtencionesCe extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh_ext')->table('atencionesCe', function (Blueprint $table) {
            $table->integer('CondicionMaterna')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh_ext')->table('atencionesCe', function (Blueprint $table) {
            $table->integer('CondicionMaterna')->default(false)->nullable()->change();
        });
    }
}
