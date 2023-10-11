<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateSolicitudProcedimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('SolicitudProcedimientos', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('SolicitudProcedimientos', 'IdDiagnostico') ){
                $table->foreignId('IdDiagnostico')->nullable();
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
        Schema::connection('sigh')->table('SolicitudProcedimientos', function (Blueprint $table) {
            $table->dropColumn('IdDiagnostico');
        });
    }
}
