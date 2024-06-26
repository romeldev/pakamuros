<?php

namespace Modules\Maestro\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class MaestroController extends Controller
{
    public function index(Request $request)
    {
        return 'modulo maestro';
    }
}
