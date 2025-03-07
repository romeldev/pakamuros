<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumRupturaAdscripcionInEspecialidades extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('especialidades', function (Blueprint $table) {

            $table->boolean('RupturaAdscripcion')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('especialidades', function (Blueprint $table) {
            
            $table->dropColumn('RupturaAdscripcion');
        });
    }
}
