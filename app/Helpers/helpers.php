<?php

use App\Helpers\Needle;

if (!function_exists('needle')) {
    function needle($resource)
    {
        return new Needle($resource);
    }
}
