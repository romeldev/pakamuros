<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertParametroAutorizaCatalogoServicio extends Migration
{
    public function up()
    {
        $ultimoId = DB::connection('sigh')
        ->table('Parametros')
        ->max('IdParametro');

        $nuevoId = $ultimoId + 1;

        DB::connection('sigh')->table('Parametros')->insert([
            'IdParametro' => $nuevoId,
            'Tipo' => 'PERMISO',
            'Codigo' => 'AutorizaCatalogoServicio',
            'Descripcion' => 'Autoriza Catalogo Servicio DNI Usuario',
        ]);

    }

    public function down()
    {
        DB::connection('sigh')->table('Parametros')
            ->where('Tipo', 'PERMISO')
            ->where('Codigo', 'AutorizaCatalogoServicio')
            ->delete();
    }
}
