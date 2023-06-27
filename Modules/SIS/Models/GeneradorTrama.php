<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;

class GeneradorTrama extends ModelEXT {

    public static function encode($struct)
    {
        $parts = [];
        foreach($struct as $config)
        {
            // convertir a string

            $value = strval($config['value']);

            $len = (int) $config['len'];

            $valueLen = strlen($value);

            if($valueLen > $len){
                throw new \Exception("El valor {$value} excede el tamaño permitido {$len}");
            }

            $dir = $config['pad_dir']=='left' ? STR_PAD_LEFT : STR_PAD_RIGHT;

            $parts[] = str_pad($value, $len, $config['pad_str'], $dir);

        }
        // dd($parts);
        return implode('|', $parts);
    }
}
