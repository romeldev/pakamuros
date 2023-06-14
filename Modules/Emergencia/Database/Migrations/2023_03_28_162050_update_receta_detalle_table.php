<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRecetaDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('RecetaDetalle', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('RecetaDetalle', 'IdFrecuencia') ){
                $table->foreignId('IdFrecuencia')->default(1);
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
        Schema::connection('sigh')->table('RecetaDetalle', function (Blueprint $table) {
            $table->dropColumn('IdFrecuencia');
        });
    }
}
