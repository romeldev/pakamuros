<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumValorNumericoLabInAtencionesDiagnostios extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('AtencionesDiagnosticos', function (Blueprint $table) {
            $table->string('ValorNumericoLabs',11)->nullable();
        });
    }

    public function down()
    {
        Schema::connection('sigh')->table('AtencionesDiagnosticos', function (Blueprint $table) {
            $table->dropColumn('ValorNumericoLabs');
        });
    }
}
