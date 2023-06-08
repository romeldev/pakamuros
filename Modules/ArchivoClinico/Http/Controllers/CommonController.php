<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ArchivoClinico\Models\Colordigito;

class CommonController extends Controller
{

    public function index(Request $request)
    {
        $func = $request->service;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    private function getCRUDArchivero()
    {
        $meta['usuarios'] = User::Activo()->DisplaySelect();
        $meta['digitos'] = Colordigito::displaySelect();

        return response()->json($meta);
    }
}
