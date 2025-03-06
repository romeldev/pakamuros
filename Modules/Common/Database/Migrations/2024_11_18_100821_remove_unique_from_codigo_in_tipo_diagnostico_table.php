<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveUniqueFromCodigoInTipoDiagnosticoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('TipoDiagnostico', function (Blueprint $table) {
            // Eliminar el índice único del campo 'Codigo'
            $table->dropUnique('TipoDiagnostico_Codigo_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('TipoDiagnostico', function (Blueprint $table) {
            // Restaurar el índice único del campo 'Codigo'
            $table->unique('Codigo');
        });
    }
}
