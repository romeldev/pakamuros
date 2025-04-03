<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

class InsertDataIntoCqxInstrumentosss extends Migration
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
                'Nombre' => 'PINZAS CRILLE CURVA',
                'IdTipoInstrumento' => 1,
            ],
            [
                'Nombre' => 'SECADOR',
                'IdTipoInstrumento' => 2,
            ],
            [
                'Nombre' => 'MANDIL',
                'IdTipoInstrumento' => 2,
            ],
            [
                'Nombre' => 'SABANA',
                'IdTipoInstrumento' => 2,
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
