<?php

use App\Helpers\Needle;

if (!function_exists('needle')) {
    function needle($resource)
    {
        return new Needle($resource);
    }
}

if (!function_exists('removeNullFromArray')) {
    function removeNullFromArray(array $array): array
    {
        return array_filter($array, function ($value) {
            return !is_null($value);
        });
    }
}

if (!function_exists('leftJoinKeysInArray')) {
    function leftJoinKeysInArray(array $needle, array $haystack): array
    {
        return array_filter($needle, function ($key) use ($haystack) {
            return !in_array($key, $haystack);
        }, ARRAY_FILTER_USE_KEY);
    }
}
