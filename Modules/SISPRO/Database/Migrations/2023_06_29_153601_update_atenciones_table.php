<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateAtencionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Atenciones', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('Atenciones', 'IdFuaAtencion') ){
                $table->foreignId('IdFuaAtencion')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Atenciones', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('Atenciones', 'IdFuaAtencion') ){
                $table->dropColumn('IdFuaAtencion')->nullable();
            }
        });
    }
}
