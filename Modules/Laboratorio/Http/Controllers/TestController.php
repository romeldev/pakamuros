<?php
declare(strict_types=1);

namespace Modules\Laboratorio\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Classes\Rust\Point;
use App\Classes\Rust\PointApi;

class TestController extends Controller
{
    public function test()
    {
        \FFI::load(__DIR__ . "/points.h");
        opcache_compile_file(__DIR__ . "/classes.php");

        $p1 = new Point(3, 4);
        $p2 = new Point(7, 9);

        $api = new PointApi();

        $d2 = $api->distance($p1, $p2);
        dd($d2);
    }
}
