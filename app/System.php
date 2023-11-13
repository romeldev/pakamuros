<?php

namespace App;

use App\SIGH\Models\Common\Parametro;
use Illuminate\Database\Eloquent\Model;

class System extends Model
{
    //

    public static function config()
    {
        return [
            'AppName' => config('app.name'),
            'AppVersion' => config('app.version'),
            'AppEnv' => config('app.env'),
            'Author' => 'developer',
            'PrinterPulling' => config('printserver.polling'),

            'EmerImprimeFua' => Parametro::where('codigo', 'EMER_IMPRIME_FUA')->first()->ValorTexto==='S',
        ];
    }
}