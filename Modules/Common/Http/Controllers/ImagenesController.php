<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\CajaCaja;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ImagenesController extends Controller
{
    public function index(Request $request)
    {
        $view = view('common::imagenes');
        return $view;
    }

}
