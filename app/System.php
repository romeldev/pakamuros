<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\Parametro;

class System extends Model
{
    public static function config()
    {
        return [
            'AppName' => config('app.name'),
            'AppVersion' => config('app.version'),
            'AppEnv' => config('app.env'),
            'Author' => 'developer',
            'PrinterPulling' => config('printserver.polling'),
            'EmerImprimeFua' => Parametro::findKey('SIS.EMER_IMPRIME_FUA')=='S',
            'CodigoEstablecimiento' => Parametro::findKey('DATOS_GENERALES.CODIGO'),

            'AtencionCeFechaExacta' => Parametro::findKey('CE_ATENCION.FECHA_EXACTA'),
        ];
    }
}