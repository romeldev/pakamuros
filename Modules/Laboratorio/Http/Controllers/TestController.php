<?php
declare(strict_types=1);

namespace Modules\Laboratorio\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Classes\Rust\Point;
use App\Classes\Rust\PointApi;
use App\Classes\Rust\Preloader;

class TestController extends Controller
{
    public function test()
    {
        $preloader = new Preloader();

        $p1 = new Point(3, 4);
        $p2 = new Point(7, 9);

        $api = new PointApi();

        $d2 = $api->distance($p1, $p2);
        dd($d2);
    }
}
