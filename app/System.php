<?php

namespace App;

use App\SIGH\Models\Maestra\Establecimiento;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\Parametro;

class System extends Model
{
    public static function config()
    {
        $estab = Establecimiento::where('Codigo', Parametro::findKey('DATOS_GENERALES.CODIGO'))->first();
        
        return [
            'AppName' => config('app.name'),
            'AppVersion' => config('app.version'),
            'AppEnv' => config('app.env'),
            'Author' => 'developer',
            'PrinterServerUrl' => config('printserver.url'),
            'PrinterPulling' => config('printserver.polling'),
            'EmerImprimeFua' => Parametro::findKey('SIS.EMER_IMPRIME_FUA')=='S',
            'IdEstablecimiento' => $estab? $estab->IdEstablecimiento: null,
            'CodigoEstablecimiento' => $estab? $estab->Codigo: null,
            'AtencionCeFechaExacta' => Parametro::findKey('CE_ATENCION.FECHA_EXACTA'),

            'ArfsisActivo' => param('ARFSIS.ACTIVO')=='1',

            'AppFirma' => param('FIRMA.APP_URL'),
            'AdmisionConsultaAutomaticaAsegurado' => param('ADMISION.CONSULTA_AUTOMATICA_ASEGURADO') == '1',
        ];
    }
}
