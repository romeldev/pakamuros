<?php

function Left($string, $len) {
    return substr($string, 0, $len);
}

function Mid($string, $start, $length) {
    return substr($string, $start-1, $length);
}

function UCase($string) {
    return strtoupper($string);
}

function Right($string, $length) {
    return substr($string, -$length);
}

function Len($string) {
    return strlen($string);
}

function InStr($string, $search)
{
    return strpos($string, $search);
}

function IsNumeric($expression)
{
    return is_numeric($expression);
}

function Asc($string)
{
    return ord($string);
}

function CInt($value)
{
    return intval($value);
}

function Format($string, $format)
{
    return Carbon\Carbon::parse($string)->format($format);
}

function Year($string)
{
    return Carbon\Carbon::parse($string)->format('Y');
}

