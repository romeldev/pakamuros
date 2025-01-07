<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColSincronizalabInServicios extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('servicios', function (Blueprint $table) {
            if(!Schema::connection('sigh')->hasColumn('servicios','SincronizaLab')){
                $table->boolean('SincronizaLab')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('servicios', function (Blueprint $table) {
            if(!Schema::connection('sigh')->hasColumn('servicios','SincronizaLab')){
                $table->dropColumn('SincronizaLab')->nullable();
            }
        });
    }
}
