<?php
declare(strict_types=1);
namespace App\Classes\Rust;

class Point
{
    public int $x;
    public int $y;

    public function __construct(int $x, int $y)
    {
        $this->x = $x;
        $this->y = $y;
    }

    public function toStruct($ffi)
    {
        $cp = $ffi->new('struct Point');
        $cp->x = $this->x;
        $cp->y = $this->y;
        return $cp;
    }
}
