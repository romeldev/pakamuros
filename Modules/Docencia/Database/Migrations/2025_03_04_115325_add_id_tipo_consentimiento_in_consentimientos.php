<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdTipoConsentimientoInConsentimientos extends Migration
{

    public function up()
    {
        Schema::table('DcConsentimientos', function (Blueprint $table) {
            $table->unsignedInteger('IdTipoConsentimiento');

            $table->foreign('IdTipoConsentimiento')->references('Id')->on('DcTiposConsentimiento');
        });
        
    }

    public function down()
    {
        Schema::table('DcConsentimientos', function (Blueprint $table) {
            $table->dropForeign(['IdTipoConsentimiento']);
            $table->dropColumn('IdTipoConsentimiento');
        });
    }
}
