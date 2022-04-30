<?php

namespace Modules\BancoSangre\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Admision\TipoEstadoCivil;
use App\Models\Admision\TipoOcupacion;
use App\Models\TipoSexo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Entities\Permanencia;
use Modules\BancoSangre\Entities\TiposDonante;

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

    private function getPermanencias(Request $request)
    {
        $meta['permanencias'] = Permanencia::DisplaySelect();
        return response()->json($meta);
    }

    private function getMetaCRUDDonacion(Request $request)
    {
        $meta['estados_civil'] = TipoEstadoCivil::DisplaySelect();
        $meta['sexos'] = TipoSexo::DisplaySelect();
        $meta['ocupaciones'] = TipoOcupacion::DisplaySelect();
        $meta['tipos_donante'] = TiposDonante::DisplaySelect();
        $meta['permanencias'] = Permanencia::DisplaySelect();
        return response()->json($meta);
    }
}
