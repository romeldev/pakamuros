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
            if( !Schema::connection('sigh')->hasColumn('RecetaDetalle', 'DosisUnitaria') ){
                $table->string('DosisUnitaria')->nullable();
            }
            if( !Schema::connection('sigh')->hasColumn('RecetaDetalle', 'UnidadMedida') ){
                $table->string('UnidadMedida')->nullable();
            }
            if( !Schema::connection('sigh')->hasColumn('RecetaDetalle', 'DuracionTratamiento') ){
                $table->string('DuracionTratamiento')->nullable();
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
            $table->dropColumn('DosisUnitaria');
            $table->dropColumn('UnidadMedida');
            $table->dropColumn('DosisUnidad');
        });
    }
}
