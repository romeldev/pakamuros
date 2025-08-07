<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Common\Models\TipoRecetaAtencion;

class AddCodigoInTipoRecetaAtencionTable extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('TipoRecetaAtencion', function (Blueprint $table) {
            $table->string('Codigo',5)->nullable();
        });

        TipoRecetaAtencion::find(1)->update(['Codigo' => 'DU']);
        TipoRecetaAtencion::find(2)->update(['Codigo' => 'UE']);
        TipoRecetaAtencion::find(3)->update(['Codigo' => 'R']);
        TipoRecetaAtencion::find(4)->update(['Codigo' => 'DM']);
    }


    public function down()
    {
        Schema::connection('sigh')->table('TipoRecetaAtencion', function (Blueprint $table) {
            $table->dropColumn('Codigo');
        });
    }
}
