<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdrecetacabeceraultimaCqxRecetadetalleultima extends Migration  
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_RecetaDetalleUltima', function (Blueprint $table) {
            $table->Integer('IdRecetaCabeceraUltima')->nullable();

            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_RecetaDetalleUltima', function (Blueprint $table) {
            $table->dropColumn('IdRecetaCabeceraUltima');
        });
    }
}
