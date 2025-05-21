<?php

namespace Modules\Topico\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Evolucion;
use Modules\AnatoPatologia\Models\TipoSolicitud;
use Modules\ConsultaExterna\Models\AtencionProcedimiento;
use Modules\Topico\Models\DiagnosticoTopico;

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
    public function getMetaDiagnosticosList(Request $request)
    {
        try {
            // Obtener y validar IdAtencion
            $idAtencion = $request->input('IdAtencion');
            
            if (!$idAtencion) {
                return response()->json([
                    'success' => false,
                    'error' => 'IdAtencion es requerido'
                ], 400);
            }

            // Obtener diagnósticos usando el scope
            $diagnosticos = AtencionDiagnostico::displaySelect($idAtencion);

            // Formatear respuesta
            return response()->json([
                'success' => true,
                'data' => [
                    'diagnosticosList' => $diagnosticos
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error al obtener diagnósticos: ' . $e->getMessage()
            ], 500);
        }
    }
    public function getProcedimientosPorDiagnostico(Request $request)
    {
        try {
            $request->validate([
                'IdDiagnostico' => 'required|integer',
                'IdAtencion' => 'required|integer'
            ]);

            $atencionActual = Atencion::findOrFail($request->IdAtencion);
            
            $procedimientos = AtencionProcedimiento::with(['atencion' => function($query) {
                    $query->select('IdAtencion', 'IdPaciente', 'FechaIngreso')
                        ->orderByDesc('FechaIngreso');
                }])
                ->whereHas('atencion', function($query) use ($atencionActual) {
                    $query->where('IdPaciente', $atencionActual->IdPaciente)
                        ->where('IdAtencion', '!=', $atencionActual->IdAtencion);
                })
                ->where('IdDiagnostico', $request->IdDiagnostico)
                // Filtro para procedimientos incompletos:
                ->whereColumn('CantidadSolicitada', '>', 'CantidadEjecutada')
                ->get(['IdAtencionProcedimiento', 'CantidadSolicitada', 'CantidadEjecutada', 'IdAtencion'])
                ->sortByDesc(function($procedimiento) {
                    return $procedimiento->atencion->FechaIngreso;
                })
                ->values();

            return response()->json([
                'success' => true,
                'data' => $procedimientos
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
