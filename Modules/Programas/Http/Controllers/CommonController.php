<?php

namespace Modules\Programas\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Admision\TipoOcupacion;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\EstadoCivil;
use App\SIGH\Models\Maestra\GradoInstruccion;
use App\SIGH\Models\SIS\TipoDocumento;
use Illuminate\Http\Request;
use Modules\Programas\Models\Periodo;
use Modules\Programas\Models\Programa;
use Modules\Programas\Models\Servicio as ProServicio;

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

    public function getServiciosPrograma($request)
    {
        $servicios = ProServicio::where('IdPrograma', $request->IdPrograma)->get();

        $data['servicios'] = $servicios->pluck('IdServicio')->toArray();

        return response()->json($data);
    }

    public function getMetaAtencionGestante($request)
    {
        $data['tiposDocumento'] = DocIdentidad::whereIn('IdDocIdentidad', [1,2,3])->displaySelect();
        $data['tiposOcupaciones'] = TipoOcupacion::displaySelect();
        $data['gradosInstruccion'] = GradoInstruccion::whereIn('IdGradoInstruccion', [2,4,6,8])->displaySelect();
        $data['estadosCiviles'] = EstadoCivil::whereIn('IdEstadoCivil', [1, 3, 2, 9])->displaySelect();

        return response()->json(['data' => $data]);
    }

    public function getMetaPeriodoForm($request)
    {
        $data['programas'] = Programa::all();
        return response()->json(['data' => $data]);
    }
}
