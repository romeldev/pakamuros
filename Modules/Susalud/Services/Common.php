<?php

namespace Modules\Susalud\Services;


class Common
{
    public static function buildApellidosNombres(string $paterno, string $materno, string $nombres): string
    {
        $paterno = trim($paterno);
        $materno = trim($materno);
        $nombres = trim($nombres);

        $value = implode(' ', [
            $paterno,
            $materno,
            $nombres,
        ]);
        return trim($value);
    }
}
