<?php

namespace App\Helpers;

class UtilityHelper
{
    public static function removeNullFromArray($array)
    {
        $new_array = array_filter($array, function ($value, $key) use ($array) {
            return $value != null;
        }, ARRAY_FILTER_USE_BOTH);
        return $new_array;
    }
}
