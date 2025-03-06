<?php

use App\Models\Parametros;
use App\SIGH\Models\Common\Parametro;
use Illuminate\Database\Migrations\Migration;

class AddParametrosIntegracionHisminsa extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Parametros::insert([
            [ 'IdParametro'=>Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 1, 
                'Tipo' => 'HISMINSA', 
                'Codigo' => 'LISTARPERIODOS', 
                'ValorTexto' => 'http://dpidesalud.minsa.gob.pe:18080/mcs-sihce-hisminsa/integracion/v1.0/listar-periodos'
            ],
            [ 'IdParametro'=>Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 2, 
                'Tipo' => 'HISMINSA', 
                'Codigo' => 'CONSULTARPERIODO', 
                'ValorTexto' => 'http://dpidesalud.minsa.gob.pe:18080/mcs-sihce-hisminsa/integracion/v1.0/consulta-periodo-apertura/'
            ],
            [ 'IdParametro'=>Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 3, 
                'Tipo' => 'HISMINSA', 
                'Codigo' => 'ACTUALIZARPAQUETE',  
                'ValorTexto' => 'http://dpidesalud.minsa.gob.pe:18080/mcs-sihce-hisminsa/integracion/v1.0/paquete/actualizar'
            ],
            [ 'IdParametro'=>Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 4, 
                'Tipo' => 'HISMINSA', 
                'Codigo' => 'ELIMINARDX', 
                'ValorTexto' => 'http://dpidesalud.minsa.gob.pe:18080/mcs-sihce-hisminsa/integracion/v1.0/diagnostico/eliminar'
            ],
       ]);
    }

    public function down()
    {
        Parametros::where('Tipo','HISMINSA')->where('Codigo','LISTARPERIODOS')->delete();
        Parametros::where('Tipo','HISMINSA')->where('Codigo','CONSULTARPERIODO')->delete();
        Parametros::where('Tipo','HISMINSA')->where('Codigo','ACTUALIZARPAQUETE')->delete();
        Parametros::where('Tipo','HISMINSA')->where('Codigo','ELIMINARDX')->delete();
    }
}
