<?php

namespace Modules\Susalud\X12\Common;

class Util
{
    public  static function parseFromEdiStr(string $ediLine, string $delimiter = '*', string $terminator = '~'): array
    {
        // remove segment terminator
        $ediLine = rtrim($ediLine, $terminator);

        // split the string by the delimiter
        $parts = explode($delimiter, $ediLine);

        return $parts;
    }

}
