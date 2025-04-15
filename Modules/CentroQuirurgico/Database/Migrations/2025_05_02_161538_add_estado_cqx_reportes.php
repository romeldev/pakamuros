<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEstadoCqxReportes extends Migration  
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_reportes', function (Blueprint $table) {
            $table->Integer('Estado')->default(false);  // Valor predeterminado false
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_reportes', function (Blueprint $table) {
            $table->dropColumn('Estado');
        });
    }
}
