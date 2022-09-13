<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Procedure;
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

    public function getMetaAdmisionRegistro($request)
    {
        $data['servicio_tipos'] = Procedure::TiposServicioSeleccionarDeEmergencia(); 
        $data['origen_tipos'] = Procedure::TiposOrigenAtencionSeleccionarViasDeConsultoriosEmergencia();
        $data['fuentes_financiamiento'] = Procedure::FuentesFinanciamientoSegunFiltro('UtilizadoEn=2 or UtilizadoEn=3');
        $data['gravedad_opciones'] = Procedure::TiposGravedadAtencionSeleccionarTodos(); 
        $data['referencia_tipos'] = Procedure::TiposReferenciaSeleccionarTodos(); 
        $data['causas_externas_morbilidad'] = Procedure::EmergenciaCausaExternaMorbilidadSeleccionarTodos(); 
        $data['referencia_servicios'] = Procedure::SuSalud_upsSeleccionarTodos(); 

        return response()->json($data);
    }

    public function getTiposFinanciamientosTarifaSeleccionarPorPlan($request)
    {
        $data['financiamiento_tipos'] = Procedure::TiposFinanciamientosTarifaSeleccionarPorPlan($request->IdFuenteFinanciamiento); 
        return response()->json($data);
    }
}
