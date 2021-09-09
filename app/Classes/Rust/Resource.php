<?php
declare(strict_types=1);
namespace App\Classes\Rust;

class Resource
{
    public function __construct()
    {
        \FFI::load(__DIR__ . "/points.h");
        opcache_compile_file(__DIR__ . "/classes.php");
    }
}
