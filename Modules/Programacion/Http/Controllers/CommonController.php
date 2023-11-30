<?php

namespace Modules\Programacion\Http\Controllers;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Modules\Programacion\Models\Consultorio;
use Modules\Programacion\Models\Departamento;
use Modules\Programacion\Models\Medicos;
use Modules\Programacion\Models\PeriodoProgramacion;
use Modules\Programacion\Models\Servicio;
use Modules\Programacion\Models\TipoHorario;
use Modules\Programacion\Models\TipoServicio;
use Modules\Programacion\Models\TipoTurno;
use Modules\Programacion\Models\Turno;
use Modules\Programacion\Models\Ups;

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
        $data['servicioOptions'] = Servicio::displaySelect();
        $data['upsOptions'] = Ups::displaySelect();
        $data['departamentoOptions'] = Departamento::displaySelect();
        $data['periodoOptions'] = PeriodoProgramacion::displaySelect();
        $data['medicoOptions'] = Medicos::displaySelect();
        $data['consultorioOptions'] = Consultorio::displaySelect();
        return response()->json($data);
    }
    
    public function getMetaSelectVisorForm($request)
    {
        $data['servicioOptions'] = Servicio::displaySelect();
        $data['upsOptions'] = Ups::displaySelect();
        $data['departamentoOptions'] = Departamento::displaySelect();
        $data['periodoOptions'] = PeriodoProgramacion::displaySelect();        
        return response()->json($data);
    }
    
    public function getMetaSelectProgramacionForm($request)
    {
        $data['turnoOptions'] = Turno::displaySelect();
        $data['medicoOptions'] = Medicos::displaySelect();
        $data['consultorioOptions'] = Consultorio::displaySelect();     
        return response()->json($data);
    }


}
