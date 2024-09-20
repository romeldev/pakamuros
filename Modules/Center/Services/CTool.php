<?php

namespace Modules\Center\Services;

class CTool
{
    public static function join(...$data)
    {
        $value = null;
        foreach($data as $key => $text){
            if($text !== null) {
                if($value===null) $value = "";
                if(trim($text) !== '') $value .= " ".trim($text);
            }
        }
        if($value === null) return null;
        return trim($value);
    }

    public static function formatUbigeo($value)
    {
        if(trim($value) === '') return null;
        return str_pad($value, 6, '0', STR_PAD_LEFT);
    }

    public static function formatIpress($value)
    {
        if(trim($value) === '') return null;
        return str_pad($value, 8, '0', STR_PAD_LEFT);
    }
}
