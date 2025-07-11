<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\Parametro;

class AddUtilidades extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('farmTipoConceptos', function (Blueprint $table) {
            $table->boolean('AplicaUtilidades')->default(false);
        });
        DB::connection('sigh')->table('farmTipoConceptos')->whereIn('codigoMINSA', ['01', '09'])
            ->update(['AplicaUtilidades' => true]);

        //ADD PARAMETRO
        Parametro::create([
            'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 1,
            'Tipo' => 'FARMACIA',
            'Codigo' => 'PorcentajeUtilidades',
            'ValorTexto' => 25,
            'Descripcion' => 'Porcentaje de utilidades aplicables a los precios por lote de medicamentos',
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('farmTipoConceptos', function (Blueprint $table) {
            $table->dropColumn('AplicaUtilidades');
        });

        //REMOVE PARAMETRO
        Parametro::where([
            'Tipo' => 'FARMACIA',
            'Codigo' => 'PorcentajeUtilidades',
        ])->delete();
    }
}
