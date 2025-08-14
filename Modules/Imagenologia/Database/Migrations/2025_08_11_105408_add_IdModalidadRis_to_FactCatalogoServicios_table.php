<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdModalidadRisToFactCatalogoServiciosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('FactCatalogoServicios', function (Blueprint $table) {
            $table->foreignId('IdTipoModalidadRis')
                ->nullable()
                ->constrained('RISTiposModalidades', 'IdTipoModalidad')
                ->comment('Referencia al tipo de modalidad RIS');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('FactCatalogoServicios', function (Blueprint $table) {
            $table->dropForeign(['IdTipoModalidadRis']);
            $table->dropColumn('IdTipoModalidadRis');
        });
    }
}
