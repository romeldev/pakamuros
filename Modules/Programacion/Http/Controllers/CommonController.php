<?php

namespace Modules\Programacion\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\ConsultaExterna\Turno;
use App\SIGH\Models\Maestra\TipoServicio;
use App\SIGH\Models\Maestra\TipoTurno;
use Illuminate\Http\Request;
use Modules\Common\Models\DepartamentoHospital;
use Modules\Common\Models\Servicio;
use Modules\Common\Models\TipoHorario;
use Modules\Common\Models\Ups;
use Modules\Common\Models\UpsDepartamentoHospital;
use Modules\Programacion\Models\Consultorio;
use Modules\Programacion\Models\Medico;
use Modules\Programacion\Models\PeriodoProgramacion;
use App\SIGH\Models\Maestra\Especialidad;
use Modules\Common\Models\ServicioTua as Actividades;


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

    public function getMetaSelectForm($request)
    {
        $data['tipoTurnosOptions'] = TipoTurno::displaySelect();
        $data['tipoServicioOptions'] = TipoServicio::displaySelect();
        $data['tipoHorarioOptions'] = TipoHorario::displaySelect();        
        //$data['servicioOptions'] = Servicio::displaySelect();
        //$data['upsOptions'] = Ups::displaySelect();
        //$data['departamentoOptions'] = DepartamentoHospital::displaySelect();
        //$data['periodoOptions'] = PeriodoProgramacion::displaySelect();
        //$data['medicoOptions'] = Medic::displaySelect();
        //$data['consultorioOptions'] = Consultorio::displaySelect();
        return response()->json($data);
    }
    
    public function getMetaSelectVisorForm($request)
    {
        $data['servicioOptions'] = Servicio::orderBy('Nombre')->displaySelect();
        $data['upsDepartamentoHospitalOptions'] = UpsDepartamentoHospital::displaySelect();
        $data['departamentoOptions'] = DepartamentoHospital::orderBy('Nombre')->displaySelect();
        $data['periodoOptions'] = PeriodoProgramacion::displaySelect();     
        $data['medicoOptions'] = Medico::activosDisplaySelect();     

        return response()->json($data);
    }
    
    public function getMetaSelectProgramacionForm($request)
    {
        // $data['turnoOptions'] = Turno::displaySelect();
        $data['turnoOptions'] = Turno::where([['Estado', 1]])->DisplaySelect();
        $data['medicoOptions'] = Medico::activosDisplaySelect();
        $data['consultorioOptions'] = Consultorio::displaySelect();     
        $data['actividadesOptions'] = Actividades::displaySelect(); 
        return response()->json($data);
    }
    public function getMetaReporteProg($request){
        $data['departamentos'] = DepartamentoHospital::displaySelect();
        $data['especialidades']= Especialidad::displaySelect();
        $data['servicios']= Consultorio::DisplaySelectPc();
        return response()->json($data);
    }


}
