<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

class InsertDataIntoCqxInstrumentos extends Migration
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
                'Nombre' => 'SEPARADORES FARABEUF',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'SEPARADOR SUPRAPUBICO DOYEN',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZAS FOERSTER RECTAS',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZAS FOERSTER CURVA',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'TIJERA METZENBAUM',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'TIJERA DE MAYO CURVA',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'TIJERA RN - CORDON',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'MANGO PARA BISTURI N° 4',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZA DISECCION SIN UÑA ,18CM',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZA DISECCION CON UÑA ,15CM',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZA BACKHAUS',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZA ALLIS',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZA BABCOCK',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZAS KELLY',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZAS CRILLE',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PINZAS COCHER CURVA',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'PORTA AGUJA DE HEGAR',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'CÀNULA DE ASPIRACION YANKAUER',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'CONTENEDOR',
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
              // Eliminar los datos insertados en la migración
            //   DB::table('cqx_instrumentos')->whereIn('IdInstrumento', [
            //     '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', 
            //     '36', '37', '38', '39', '40', '41', '42', '43' // Puedes agregar más si es necesario
            // ])->delete();
    }
}
