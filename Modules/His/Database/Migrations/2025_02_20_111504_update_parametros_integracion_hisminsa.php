<?php

use App\SIGH\Models\Common\Parametro;
use Illuminate\Database\Migrations\Migration;


class UpdateParametrosIntegracionHisminsa extends Migration
{

    public function up()
    {
        Parametro::where('Tipo','HISMINSA')->where('Codigo','ACTUALIZARPAQUETE')->update([
            'Codigo' => 'REGISTRARATENCION',
            'ValorTexto' => 'https://dservicios.minsa.gob.pe/mcs-interoperabilidad-hisminsa/servicio/atencion/v1.0/registrarAtencion'
        ]);

        Parametro::where('Tipo','HISMINSA')->where('Codigo','ELIMINARDX')->update([
            'Codigo' => 'ELIMINARATENCION',
            'ValorTexto' => 'https://dservicios.minsa.gob.pe/mcs-interoperabilidad-hisminsa/servicio/atencion/v1.0/eliminarAtencion'
        ]);

        Parametro::insert([
            [ 'IdParametro'=>Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 1, 
                'Tipo' => 'HISMINSA', 
                'Codigo' => 'USERNAME', 
                'ValorTexto' => 'usr_00004210'
            ],
            [ 'IdParametro'=>Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 2, 
                'Tipo' => 'HISMINSA', 
                'Codigo' => 'IPCLIENT', 
                'ValorTexto' => '190.119.93.164'
            ],
       ]);
    }

    public function down()
    {
        Parametro::where('Tipo','HISMINSA')->where('Codigo','REGISTRARATENCION')->update([
            'Codigo' => 'ACTUALIZARPAQUETE',
            'ValorTexto' => 'http://dpidesalud.minsa.gob.pe:18080/mcs-sihce-hisminsa/integracion/v1.0/paquete/actualizar'
        ]);

        Parametro::where('Tipo','HISMINSA')->where('Codigo','ELIMINARATENCION')->update([
            'Codigo' => 'ELIMINARDX',
            'ValorTexto' => 'http://dpidesalud.minsa.gob.pe:18080/mcs-sihce-hisminsa/integracion/v1.0/diagnostico/eliminar'
        ]);

        Parametro::where('Tipo','HISMINSA')->where('Codigo','USERNAME')->delete();
        Parametro::where('Tipo','HISMINSA')->where('Codigo','IPCLIENT')->delete();
    }
}
