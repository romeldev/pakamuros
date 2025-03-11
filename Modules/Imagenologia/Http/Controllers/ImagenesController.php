<?php

namespace Modules\Imagenologia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ImagenesController extends Controller
{
    public function index(Request $request)
    {
        $view = view('imagenologia::imagenes');
        return $view;
    }

}
