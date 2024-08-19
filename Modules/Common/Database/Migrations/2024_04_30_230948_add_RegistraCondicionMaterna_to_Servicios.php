<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddRegistraCondicionMaternaToServicios extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            $table->boolean('RegistraCondicionMaterna')->default(false);



        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            $table->dropColumn('RegistraCondicionMaterna');
        });
    }
}
