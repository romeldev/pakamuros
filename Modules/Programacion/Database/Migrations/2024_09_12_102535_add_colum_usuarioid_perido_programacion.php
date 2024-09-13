<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumUsuarioidPeridoProgramacion extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('PeriodoProgramacion', function (Blueprint $table) {
            $table->unsignedBigInteger('IdUsuarioCrea')->nullable();
            $table->unsignedBigInteger('IdUsuarioModifica')->nullable();
            $table->dateTime('FechaCrea')->nullable();
            $table->dateTime('FechaModifica')->nullable();
            
        });
    }

    public function down()
    {
        Schema::connection('sigh')->table('PeriodoProgramacion', function (Blueprint $table) {
            $table->dropColumn('IdUsuarioCrea');
            $table->dropColumn('IdUsuarioModifica');
            $table->dropColumn('FechaCrea');
            $table->dropColumn('FechaModifica');
        });
    }
}
