<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipoAtencionAtenciones extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('Atenciones', function (Blueprint $table) {
           
            $table->string('IntraExtraMural',1)->nullable(); // (I,E)
            $table->boolean('Interconsulta')->default(0);
        });
    }


    public function down()
    {
        Schema::connection('sigh')->table('Atenciones', function (Blueprint $table) {
            $table->dropColumn(['IntraExtraMural', 'Interconsulta']);
        });
    }
}
