<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIddetalleultimaToDetalleDosis extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_DetalleDosis', function (Blueprint $table) {
          
            $table->foreignId('idRecetaDetalleUlima')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_DetalleDosis', function (Blueprint $table) {
            $table->dropColumn('idRecetaDetalleUlima');
        });
    }
}
