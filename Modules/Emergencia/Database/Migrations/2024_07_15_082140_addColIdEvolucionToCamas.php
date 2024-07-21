<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColIdEvolucionToCamas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Camas', function (Blueprint $table) {
            $table->foreignId('IdEstancia')->nullable();
            $table->foreignId('IdAtencion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Camas', function (Blueprint $table) {
            $table->dropColumn('IdEstancia');
            $table->dropColumn('IdAtencion');
        });
    }
}
