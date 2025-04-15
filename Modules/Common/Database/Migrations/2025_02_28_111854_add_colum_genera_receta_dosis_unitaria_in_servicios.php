<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumGeneraRecetaDosisUnitariaInServicios extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('servicios', function (Blueprint $table) {
            $table->boolean('GeneraRecetaDU')->default(false);
        });
    }

    public function down()
    {
        Schema::connection('sigh')->table('servicios', function (Blueprint $table) {
            $table->dropColumn('GeneraRecetaDU');
        });
    }
}
