<?php
namespace App\Http\Controllers;

use Modules\SIS\Models\FuaError;
use Modules\SISPRO\Models\Fua;

class TestController extends Controller
{
    public function index()
    {
        $fua = Fua::find('252743');
        // $fua = Fua::find('252649');

        $fuaError = FuaError::where([
            'IdFua' => $fua->IdFua,
            'IdPackage' => $fua->IdPaqueteActual,
        ])->get();


        dd($fuaError->toArray(), $fua->fuaError->toArray());

    }

}
