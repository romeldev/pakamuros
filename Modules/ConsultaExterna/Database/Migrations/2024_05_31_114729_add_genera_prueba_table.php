<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGeneraPruebaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Citas', function (Blueprint $table) {
            $table->unsignedBigInteger('IdEmpleadoPrueba')->nullable();
            $table->integer('EsPrograma')->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Citas', function (Blueprint $table) {
            $table->dropColumn('IdEmpleadoPrueba');
            $table->dropColumn('EsPrograma');
        });
    }
}
