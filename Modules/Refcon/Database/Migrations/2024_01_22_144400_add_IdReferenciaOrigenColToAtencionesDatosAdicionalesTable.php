<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdReferenciaOrigenColToAtencionesDatosAdicionalesTable extends Migration
{
    /**
     * Run the migrations.
     *p
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('AtencionesDatosAdicionales', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('AtencionesDatosAdicionales', 'IdReferenciaOrigen') ){
                $table->foreignId('IdReferenciaOrigen')->nullable();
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
        // Schema::connection('sigh')->table('AtencionesDatosAdicionales', function (Blueprint $table) {
        //     $table->dropColumn('IdReferenciaOrigen')->nullable();
        // });
    }
}
