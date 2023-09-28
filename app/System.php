<?php

namespace App;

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
        ];
    }
}