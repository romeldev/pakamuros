<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertCqxSetDetalleEquipoRopaFromExcel extends Migration
{


    protected $nombres = [
        'SECADOR',
        'MANDIL',
        'FUNDA DE MESA MAYO',
        'ACOLCHADO',
        'SABANA DE MEDIA LUNA',
        'MANDILES',
        'CAMPOS 90X90 (OPCIONAL)',
        'SABANAS',
        'PONCHO SIN BOLSILLO',
        'CAMPO 90X90',
    ];


    public function up()
    {


        foreach ($this->nombres as $nombre) {

            DB::table('cqx_instrumentos')->updateOrInsert(
                ['Nombre' => trim($nombre)],
                ['Codigo' => null, 'IdTipoInstrumento' => 1]
            );
        }
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('cqx_instrumentos')
            ->whereIn('Nombre', array_map('trim', $this->nombres))
            ->delete();
    }
}
