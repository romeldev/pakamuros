<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class FingerprintController extends Controller
{
    public function viewWsq(Request $request)
    {
        $inputB64 = "";

        $path = "C:/firgerprint/FpMV/bin/demo.png";

        // devolver una imagen al frontend
        return response()->file($path);
    }
}
