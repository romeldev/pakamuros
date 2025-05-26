<?php

namespace Modules\His\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\Etnia;
use App\SIGH\Models\Maestra\Pais;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\Common\Models\HisProfesion;
use Modules\ConsultaExterna\Models\HisLab;
use Modules\His\Models\HisAtencion;
use Modules\His\Models\HisCondicion;
use Modules\His\Models\HisEstado;
use Modules\His\Models\HisFinanciador;
use Modules\His\Models\HisTipoActividad;
use Modules\His\Models\HisTipoDocumento;
use Modules\Maestro\Models\TipoEdad;
use Modules\Maestro\Models\TipoSexo;
use Modules\Programacion\Models\ProgramacionMedica;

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

        $data['tiposDocumento'] = HisTipoDocumento::DisplaySelect();
        $data['etnias'] = Etnia::where('IdEtniaSis','<>', null)->DisplaySelectHis();
        $data['condiciones'] = Atencion::tiposCondicion();
        $data['tiposEdad'] = TipoEdad::whereIn('Codigo',['A','M','D'])->DisplaySelect();
        $data['financiadores'] = HisFinanciador::DisplaySelect();
        $data['tiposSexo'] = TipoSexo::DisplaySelect();
        $data['paises'] = Pais::DisplaySelect();
        $data['profesiones'] = HisProfesion::DisplaySelect();
        $data['condicionesEmpleado'] = HisCondicion::where('Estado','1')->DisplaySelect();
        $data['hisEstados'] = HisEstado::DisplaySelect();
        $data['condicionesGestante'] = HisAtencion::CondicionesGestante();
        return response()->json($data);
    }

    public function getMetaHisList(){

        $data['hisEstados'] = HisEstado::DisplaySelect();
        return response()->json($data);
    }

    public function getConsultoriosMedico(Request $request){

        if( !$request->IdMedico || !$request->FechaInicio || !$request->FechaFin )
            return response()->json([]);
        
        $fechaInicio = Carbon::parse($request->FechaInicio);
        $fechaFin    = Carbon::parse($request->FechaFin);

        $data = ProgramacionMedica::where('IdMedico', $request->IdMedico)
                            ->whereDate('Fecha', '>=', $fechaInicio->format('Y-m-d'))
                            ->whereDate('Fecha', '<=', $fechaFin->format('Y-m-d'))
                            ->whereTime('HoraInicio', '>=', $fechaInicio->format('H:i'))
                            ->whereTime('HoraInicio', '<=', $fechaFin->format('H:i'))
                            ->pluck('IdServicio')
                            ->unique()
                            ->values()
                            ->toArray();
                 
        return response()->json($data);

    }
}
