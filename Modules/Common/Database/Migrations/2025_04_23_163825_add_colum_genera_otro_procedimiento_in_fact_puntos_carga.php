<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Common\Models\FactPuntoCarga;

class AddColumGeneraOtroProcedimientoInFactPuntosCarga extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('FactPuntosCarga', function (Blueprint $table) {
            $table->boolean('GeneraOtroProcedimiento')->default(false);
        });

        $puntos = [21,23,20,22,2,11,2040];
        FactPuntoCarga::whereIn('IdPuntoCarga',$puntos)->update(['GeneraOtroProcedimiento' => true]);
    }


    public function down()
    {
        Schema::connection('sigh')->table('FactPuntosCarga', function (Blueprint $table) {
            $table->dropColumn('GeneraOtroProcedimiento');
        });
    }
}
