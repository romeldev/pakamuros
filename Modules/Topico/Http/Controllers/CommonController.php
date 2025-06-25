<?php

namespace Modules\Topico\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Evolucion;
use Illuminate\Support\Facades\DB;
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

        // 1. Obtener la atención ACTUAL con el IdServicioIngreso
        $atencionActual = Atencion::select('IdPaciente', 'FechaIngreso', 'IdAtencion', 'IdServicioIngreso')
                                ->findOrFail($request->IdAtencion);
        
        // 2. Formatear fecha para SQL Server
        $fechaFormateada = now()->parse($atencionActual->FechaIngreso)->format('Y-m-d H:i:s.v');
        
        // 3. Consulta segura para SQL Server con filtro por IdServicioIngreso
        $procedimientos = AtencionProcedimiento::with(['atencion' => function($query) {
                $query->select('IdAtencion', 'IdPaciente', 'FechaIngreso', 'IdServicioIngreso');
            }])
            ->whereHas('atencion', function($query) use ($fechaFormateada, $atencionActual) {
                $query->where('IdPaciente', $atencionActual->IdPaciente)
                      ->where('FechaIngreso', '<', DB::raw("CONVERT(datetime, '{$fechaFormateada}', 121)"))
                      ->where('IdAtencion', '!=', $atencionActual->IdAtencion)
                      ->where('IdServicioIngreso', $atencionActual->IdServicioIngreso); // Nuevo filtro
            })
            ->where('IdDiagnostico', $request->IdDiagnostico)
            ->whereColumn('CantidadSolicitada', '>', 'CantidadEjecutada')
            ->get(['IdAtencionProcedimiento', 'CantidadSolicitada', 'CantidadEjecutada', 'IdAtencion'])
            ->sortByDesc(function($procedimiento) {
                return $procedimiento->atencion->FechaIngreso;
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => $procedimientos,
            'meta' => [
                'id_atencion_referencia' => $atencionActual->IdAtencion,
                'fecha_referencia' => $fechaFormateada,
                'id_servicio_ingreso' => $atencionActual->IdServicioIngreso // Nuevo meta dato
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'trace' => env('APP_DEBUG') ? $e->getTrace() : null
        ], 500);
    }
}

}
