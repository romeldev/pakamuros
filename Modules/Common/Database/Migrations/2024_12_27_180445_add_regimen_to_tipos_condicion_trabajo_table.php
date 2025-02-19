<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddRegimenToTiposCondicionTrabajoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('TiposCondicionTrabajo', function (Blueprint $table) {
            $table->integer('IdRegimenLaboral')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('TiposCondicionTrabajo', function (Blueprint $table) {
            $table->dropColumn('IdRegimenLaboral');
        });
    }
}
