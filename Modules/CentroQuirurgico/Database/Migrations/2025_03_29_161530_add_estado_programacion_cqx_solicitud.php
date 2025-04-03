<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEstadoProgramacionCqxSolicitud extends Migration  
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_solicitud_sala_operaciones', function (Blueprint $table) {
            $table->Integer('EstadoProgramacion')->default(false);  // Valor predeterminado false

            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_solicitud_sala_operaciones', function (Blueprint $table) {
            $table->dropColumn('EstadoProgramacion');
        });
    }
}
