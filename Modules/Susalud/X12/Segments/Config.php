<?php

namespace Modules\Susalud\X12\Segments;

class Config
{
    public static function getDelimiter(): string
    {
        return '*';
    }

    public static function getSegmentTerminator(): string
    {
        return '~';
    }

    public static function getVersion(): string
    {
        return '005010X222A1';
    }
}
