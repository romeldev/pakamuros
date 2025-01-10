<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDatosAcompanianteEmergencia extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('AtencionesDatosAdicionales', function (Blueprint $table) {
            $table->unsignedInteger('IdParentescoAcompaniante')->nullable();
            $table->string('TelefonoAcompaniante',10)->nullable();
            $table->string('EmailAcompaniante',50)->nullable();

        });
    }


    public function down()
    {
        Schema::connection('sigh')->table('AtencionesDatosAdicionales', function (Blueprint $table) {
            $table->dropColumn('IdParentescoAcompaniante');
            $table->dropColumn('TelefonoAcompaniante');
            $table->dropColumn('EmailAcompaniante');
        });
    }
}
