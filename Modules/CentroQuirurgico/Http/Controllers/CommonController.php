<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use App\Models\Servicio;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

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

    private function getMetaCRUDSolicitudSalaOpe(){
        $meta['servicios'] = Servicio::orderBy('Nombre')->DisplaySelect();
        $meta['usuarios'] = User::DisplaySelect();

        return response()->json($meta);
    }

}
