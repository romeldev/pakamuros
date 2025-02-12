<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddEstadoToTiposCondicionTrabajoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        /*Schema::connection('sigh')->table('TiposCondicionTrabajo', function (Blueprint $table) {
            $table->boolean('Estado')->nullable();
        });*/

        if (Schema::connection('sigh')->hasTable('TiposCondicionTrabajo')) {
            if (!Schema::connection('sigh')->hasColumn('TiposCondicionTrabajo', 'Estado')) {
                Schema::connection('sigh')->table('TiposCondicionTrabajo', function (Blueprint $table) {
                    $table->boolean('Estado')->nullable();
                });
            }
        } 


        // Establece un valor específico para los registros existentes
        DB::connection('sigh')->table('TiposCondicionTrabajo')->update(['Estado' => true]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('TiposCondicionTrabajo', function (Blueprint $table) {
            $table->dropColumn('Estado');
        });
    }
}
