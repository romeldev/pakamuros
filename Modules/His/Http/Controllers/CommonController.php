<?php

namespace Modules\His\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\CondicionTrabajo;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Etnia;
use App\SIGH\Models\Maestra\Pais;
use App\SIGH\Models\Maestra\TipoEmpleado;
use Illuminate\Http\Request;
use Modules\ConsultaExterna\Models\HisLab;
use Modules\His\Models\HisEstado;
use Modules\His\Models\HisFinanciador;
use Modules\His\Models\HisTipoActividad;
use Modules\Maestro\Models\TipoEdad;
use Modules\Maestro\Models\TipoSexo;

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
        $meta['TiposActividad'] = HisTipoActividad::displaySelect();
        return response()->json($meta);
    }

    public function getMetaHisForm(){
        $data['servicios'] = Servicio::where('idEstado','1')->DisplaySelect();
        $data['tiposDocumento'] = DocIdentidad::DisplaySelect();
        $data['etnias'] = Etnia::where('IdEtniaSis','<>', null)->DisplaySelect(); // ok
        $data['condiciones'] = Atencion::tiposCondicion(); // ok
        $data['tiposEdad'] = TipoEdad::whereIn('Codigo',['A','M','D'])->DisplaySelect(); // ok
        $data['financiadores'] = HisFinanciador::DisplaySelect();
        $data['tiposSexo'] = TipoSexo::DisplaySelect();
        $data['paises'] = Pais::DisplaySelect();
        $data['condicionesTrabajo'] = CondicionTrabajo::DisplaySelect();
        $data['tiposEmpleado'] = TipoEmpleado::DisplaySelect();
        $data['hisEstados'] = HisEstado::DisplaySelect();
        return response()->json($data);
    }
}
