<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Common\Models\Parametro;
use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\Sistema;

class SpaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $pathLogoApp = Parametro::findKey('IMAGEN.APP');
        $urlLogo = null;
        if(Storage::disk('public')->exists($pathLogoApp)){
            $urlLogo = Storage::disk('public')->url($pathLogoApp);
        }

        return view('spa', compact('urlLogo'));
    }
    public function getLogos()
    {
        $sistema = new Sistema();
        return response()->json(['data' => $sistema->Logos]);
    }

}
