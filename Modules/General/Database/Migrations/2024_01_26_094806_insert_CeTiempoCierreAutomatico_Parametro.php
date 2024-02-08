<?php

use App\SIGH\Models\Common\Parametro;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertCeTiempoCierreAutomaticoParametro extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $newId = Parametro::max('IdParametro') + 1;
        Parametro::create([
            'IdParametro' =>$newId,
            'Tipo' => 'CE_ATENCION',
            'Codigo' => 'TIEMPO_CIERRE',
            'ValorTexto' => 60,
            'Descripcion' => 'Tiempo en dias para cerrar cuentas sis de CE',
            'Grupo' => 'CE_ATENCION',
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Parametro::where([
            'Tipo' => 'CE_ATENCION',
            'Codigo' => 'TIEMPO_CIERRE',
        ])->delete();
    }
}
