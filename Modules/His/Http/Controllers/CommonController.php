<?php

namespace Modules\His\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Etnia;
use Illuminate\Http\Request;
use Modules\ConsultaExterna\Models\HisLab;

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

    public function getMetaLabList(){
        $meta['hisLab']       = HisLab::where('Estado','1')->displaySelect();
        return response()->json($meta);
    }

    public function getMetaHisForm(){
        $data['servicios'] = Servicio::where('idEstado','1')->DisplaySelect();
        $data['tiposDoc'] = DocIdentidad::DisplaySelect();
        $data['etnias'] = Etnia::DisplaySelectHis();
        $data['condiciones'] = Atencion::tiposCondicion();
        return response()->json($data);
    }
}
