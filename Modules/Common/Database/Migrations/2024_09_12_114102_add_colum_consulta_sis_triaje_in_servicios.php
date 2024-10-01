<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumConsultaSisTriajeInServicios extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            $table->boolean('ConsultaSisTriaje')->default(false);
        });
    }


    public function down()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            $table->dropColumn('ConsultaSisTriaje');
        });
    }
}
