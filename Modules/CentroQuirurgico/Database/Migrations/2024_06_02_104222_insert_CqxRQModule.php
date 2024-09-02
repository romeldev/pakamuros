<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\CentroQuirurgico\Models\RQTipoRiesgo;
use Modules\Common\Models\ListBarItem;

class InsertCqxRQModule extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        ListBarItem::insert([
            [
                'Texto' => 'Riesgo Cardiovascular',
                'Clave' => 'CqxRQCardio',
                'IdListGrupo' => 2003,
                'Indice' => 8,
                'KeyIcon' => 'HistoriaClinica',
            ],
            [
                'Texto' => 'Riesgo Anestésico',
                'Clave' => 'CqxRQAnestesio',
                'IdListGrupo' => 2003,
                'Indice' => 8,
                'KeyIcon' => 'HistoriaClinica',
            ],
            [
                'Texto' => 'Riesgo Otros',
                'Clave' => 'CqxRQOtros',
                'IdListGrupo' => 2003,
                'Indice' => 8,
                'KeyIcon' => 'HistoriaClinica',
            ],
            [
                'Texto' => 'Carga Laboratorio',
                'Clave' => 'CqxRQCargaLab',
                'IdListGrupo' => 2003,
                'Indice' => 8,
                'KeyIcon' => 'HistoriaClinica',
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        ListBarItem::whereIn('Clave', ['CqxRQCardio', 'CqxRQAnestesio', 'CqxRQOtros', 'CqxRQCargaLab'])->delete();
    }
}
