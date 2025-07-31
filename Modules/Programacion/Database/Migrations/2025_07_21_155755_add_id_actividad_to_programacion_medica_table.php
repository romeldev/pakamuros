<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdActividadToProgramacionMedicaTable extends Migration
{
    public function up()
    {
        Schema::connection('sigh')->table('ProgramacionMedica', function (Blueprint $table) {
            $table->unsignedBigInteger('IdActividad')->nullable(); 
        });
    }

    public function down()
    {
        Schema::connection('sigh')->table('ProgramacionMedica', function (Blueprint $table) {
            $table->dropColumn('IdActividad');
        });
    }
}
