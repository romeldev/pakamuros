<?php

namespace App\Core;

class Pktool
{
    public static function bin()
    {
        return base_path('bin\\pktools\\pktools');
    }

    public static function exec($args)
    {
        $bin = self::bin();
        $cmd = null;
        //verificar si es array
        if(is_array($args)) {
            foreach ($args as $key => $value) {
                $cmd .= "--{$key}=\"{$value}\" ";
            }
        }else {
            $cmd = $args;
        }

        $cmd = trim($cmd);

        $cmd = "\"{$bin}\" {$cmd}";

        exec($cmd, $output, $return);

        if($return !== 0) {
            throw new \Exception('Error al ejecutar el comando');
        }

        return true;
    }
}
