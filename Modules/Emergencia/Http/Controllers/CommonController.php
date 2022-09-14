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


        // para la informacion del paciente
        $data['documento_tipos'] = Procedure::TiposDocIdentidadSeleccionarTodos();
        $data['historia_tipos'] = Procedure::TiposNumeracionHistoriaSeleccionarTodos();
        $data['sexo_tipos'] = Procedure::TiposSexoSeleccionarTodos();
        $data['etnias'] = Procedure::EtniaHISseleccionarTodos();
        $data['idiomas'] = Procedure::TiposIdiomasSeleccionarTodos();
        $data['estados_civiles'] = Procedure::TiposEstadoCivilTodos();
        $data['instruccion_grados'] = Procedure::TiposGradoInstruccionTodos();
        $data['procedencia_tipos'] = Procedure::TiposProcedenciaTodos();
        $data['ocupaciones'] = Procedure::TiposOcupacionTodos();
        $data['edad_tipos'] = Procedure::TiposEdadSeleccionarTodos();
        $data['paises'] = Procedure::PaisesSeleccionarTodos();
        $data['departamentos'] = Procedure::DepartamentosSeleccionarTodos();

        return response()->json($data);
    }

    public function getTiposFinanciamientosTarifaSeleccionarPorPlan($request)
    {
        $data['financiamiento_tipos'] = Procedure::TiposFinanciamientosTarifaSeleccionarPorPlan($request->IdFuenteFinanciamiento); 
        return response()->json($data);
    }
}
