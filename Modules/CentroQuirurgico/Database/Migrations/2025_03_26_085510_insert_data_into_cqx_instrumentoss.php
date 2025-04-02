<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

class InsertDataIntoCqxInstrumentoss extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Insertar datos en la tabla 'programaciones'
        DB::table('cqx_instrumentos')->insert([

            [
                'Nombre' => 'PINZAS COCHER',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'VALVA MALEABLE',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'TIJERA DE MAYO CURVA (GRANDE Y MEDIANA)',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZA DISECCION SIN UÑA ,20 CM',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZA ALLIS PEQUEÑAS',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZAS KELLY CURVA',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZA DISECCION SIN UÑA',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZA DISECCION CON UÑA',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZAS COCHER RECTA - CURVA',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'TIJERA DE MAYO CURVA ( 1 ANILLAS DORADAS)',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZA ALLIS GRANDE',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'TIJERA DE MAYO – (CURVA -CORDON)',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZA COCHER RECTA',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZA COCHER CURVA',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'ESPECULO VAGINAL MEDIANO',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZA HERINA, POZZI.',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'CURETA UTERINA FENESTRADA N° 8',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'CURETA UTERINA(HEANEY) DENTADA',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'CURETAS UTERINAS FENESTRADAS, SIMS MEDIANAS',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'HISTEROMETRO',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'SEPARADOR DOYEN',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'CURETA PUERPERAL',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'CURETA N° 3',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZA FALSOS GERMENES',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'ESPECULO VAGINAL',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZA HERINA',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'CURETA N° 6',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'DILATADOR DE HEGAR N° 07/8',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'DILATADOR DE HEGAR N° 17/19',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'DILATADOR DE HEGAR N° 37/39',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'DILATADOR DE HEGAR',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'CURETA UTERINA SIMS FENESTRADA CORTANTE N°1',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'CURETA UTERINA SIMS FENESTRADA CORTANTE S/ N',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'CURETA UTERINA, HEANEY (DENTADA)',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZA BOZEMAN',
                'IdTipoInstrumento' => 1,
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
       
    }
}
