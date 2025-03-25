<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddGeneraCitaInTiposServicios extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('TiposServicio', function (Blueprint $table) {
            if (!Schema::connection('sigh')->hasColumn('TiposServicio', 'GeneraCita')) {
                $table->boolean('GeneraCita')->default(false);
            }
        });

        DB::connection('sigh')->table('TiposServicio')
                                ->whereIn('IdTipoServicio',[1,9])
                                ->update(['GeneraCita'=>true]);
    }


    public function down()
    {
        Schema::connection('sigh')->table('TiposServicio', function (Blueprint $table) {
            $table->dropColumn('GeneraCita');
        });
    }
}
