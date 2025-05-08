<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateCqxSetEquipoRopa extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('cqx_SetEquipoRopa')
        ->where('Nombre','like','%K%')
        ->update([
            'Nombre'=>DB::raw("REPLACE(Nombre,'K','QU')")
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('cqx_SetEquipoRopa')
        ->where('Nombre','like','%QU%')
        ->update([
            'Nombre'=>DB::raw("REPLACE(Nombre,'QU','K')")
        ]); 
    }
}
