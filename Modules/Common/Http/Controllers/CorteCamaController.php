<?php

namespace Modules\Common\Http\Controllers;

use App\SIGH\Models\Common\Diagnostico;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Common\Http\Requests\CorteCamaRequest;
use Modules\Common\Http\Resources\CorteCamaExcelExport;
use Modules\Common\Http\Resources\CorteCamaResource;
use Modules\Common\Models\CorteCama;
 
class CorteCamaController extends Controller
{
    public function index(Request $request)
    {
        $data = CorteCama::query()
            ->when($request->DesdeFecha, function ($q, $value) {
                $q->whereDate('FechaCorte', '>=', $value);
            })
            ->when($request->HastaFecha, function ($q, $value) {
                $q->whereDate('FechaCorte', '<=', $value);
            })
            ->paginate($request->itemsPerPage?? 10);

        return CorteCamaResource::collection($data);
    }
    
    public function show(CorteCama $cortecama)
    {
        return new CorteCamaResource($cortecama);
    }

    public function destroy(Request $request, CorteCama $cortecama)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $cortecama->deleteData($request);
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
    public function excel($cortecama)
    {
        $archivoName = 'CORTE_DE_CAMAS_' . $cortecama . '.xlsx';
        
        $corte = CorteCama::with([
            'usuarioCorte',
            'detallesCorte.paciente',
            'detallesCorte.cama',
            'detallesCorte.estadocama',
            'detallesCorte.servicioCamasProp',
            'detallesCorte.servicioCamas',
            'detallesCorte.servicioCamas.especialidad',
            'detallesCorte.servicioCamas.especialidad.departamento',
            'detallesCorte.servicioCamas.tipoServicio',
        ])->findOrFail($cortecama);
        // Obtener todos los IDs de diagnósticos de una sola consulta
        $allDiagnosticosIds = $corte->detallesCorte->pluck('Dx')->flatten()->filter()->unique()->toArray();
        
        // Precargar los diagnósticos
        $diagnosticosData = Diagnostico::whereIn('IdDiagnostico', $allDiagnosticosIds)
            ->get(['IdDiagnostico', 'CodigoCIE10', 'Descripcion'])
            ->mapWithKeys(function ($item) {
                return [$item->IdDiagnostico => [
                    'codigo' => $item->CodigoCIE10,
                    'descripcion' => $item->Descripcion
                ]];
            })->toArray();
        // Preparar los datos para la vista
        $filteredData = $corte->detallesCorte->map(function ($item) use ($corte, $diagnosticosData) {
            // Formatear diagnósticos con código + descripción y saltos de línea
            $diagnosticosFormateados = [];
            if (!empty($item->Dx)) {
                foreach ($item->Dx as $diagnosticoId) {
                    if (isset($diagnosticosData[$diagnosticoId])) {
                        $diagnosticosFormateados[] = $diagnosticosData[$diagnosticoId]['codigo'] . ' - ' . 
                                                $diagnosticosData[$diagnosticoId]['descripcion'];
                    }
                }
            }
            return [
                'IdCama' => $item->IdCama,
                'CodigoCama' => optional($item->cama)->Codigo ?? 'N/A',
                'Estado' => optional($item->estadoCama)->Descripcion ?? 'N/A',
                'TipoCama' => optional($item->cama->tipocama)->Descripcion ?? 'N/A',
                'EsAislado' => $item->EsAislado == 1 ? 'SI' : 'NO',
                'ConOxigeno' => $item->ConOxigeno == 1 ? 'SI' : 'NO',
                'ConVentilador' => $item->ConVentilador == 1 ? 'SI' : 'NO',
                'EquipoMulti' => $item->EquipoMulti == 1 ? 'SI' : 'NO',
                'MonitorFetal' => $item->MonitorFetal == 1 ? 'SI' : 'NO',
                'BombaInfusion' => $item->BombaInfusion == 1 ? 'SI' : 'NO',
                'ServicioPropietario' => optional($item->servicioCamasProp)->Nombre ?? 'N/A',
                'ServicioUbicacion' => optional($item->servicioCamas)->Nombre ?? 'N/A',
                'Especialidad' => optional($item->servicioCamas->especialidad)->Nombre ?? 'N/A',
                'Departamento' => optional($item->servicioCamas->especialidad->departamento)->Nombre ?? 'N/A',
                'TipoServicio' => optional($item->servicioCamas->tipoServicio)->Descripcion ?? 'N/A',
                'FechaCorte' => $corte->FechaCorte->format('d/m/Y H:i'),
                'UsuarioCorte' => $corte->usuarioCorte->ApellidosNombres ?? 'N/A',
                'Paciente' => $item->paciente->ApellidosNombres ?? null,
                'Dx' => !empty($diagnosticosFormateados) ? implode("<br>", $diagnosticosFormateados) : 'N/A',
                'Prestada' => $this->esCamaPrestada($item) ? 'SI' : 'NO'
            ];
        });
    
        // Resumen del corte
        $resumen = [
            'total_camas' => $corte->detallesCorte->count(),
            'camas_disponibles' => $corte->detallesCorte->where('IdEstadoCama', 1)->count(),
            'camas_ocupadas' => $corte->detallesCorte->where('IdEstadoCama', 3)->count(),
            'camas_reservadas' => $corte->detallesCorte->where('IdEstadoCama', 2)->count(),
            'camas_limpieza' => $corte->detallesCorte->where('IdEstadoCama', 4)->count(),
            'camas_reparacion' => $corte->detallesCorte->where('IdEstadoCama', 5)->count(),
            'camas_no_disponible' => $corte->detallesCorte->where('IdEstadoCama', 6)->count(),
            'fecha_corte' => $corte->FechaCorte->format('d/m/Y H:i'),
            'camas_prestadas' => $corte->detallesCorte->filter(function($item) {
            // Asegurarnos de que ambos valores existen y son comparables
            $idPropietario = is_object($item->IdServicioPropietario) 
                ? $item->servicioCamasProp->IdServicio 
                : $item->IdServicioPropietario;
            
            $idUbicacion = is_object($item->IdServicioUbicacionActual) 
                ? $item->servicioCamas->IdServicio 
                : $item->IdServicioUbicacionActual;
            
            return $idPropietario != $idUbicacion;
        })->count(),
            'usuario_corte' => $corte->usuarioCorte->ApellidosNombres ?? 'N/A'
        ];
    
        $view = view('common::reports.excel.corte', [
            'data' => $filteredData,
            'resumen' => $resumen
        ]);
    
        return Excel::download(new CorteCamaExcelExport($view), $archivoName);
    }

    public function generarPdf(CorteCama $cortecama, Request $request)
    {
        // Obtener los datos con sus relaciones
        $cama = $cortecama->load([
            'detallesCorte.cama',
            'detallesCorte.estadocama',
            'detallesCorte.servicioCamasProp',
            'detallesCorte.servicioCamas'
        ]);
    
        // Pasar los datos a la vista
        $view = view('common::reports.cortecama', compact('cama'))->render();
    
        // Si el formato es HTML, devolver la vista
        if ($request->format == 'html') return $view;
    
        // Generar el PDF
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '12mm');
        $pdf->setOption('margin-right', '12mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $cortecama->usuarioCorte->ApellidosNombres ?? 'NA');
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
    
        return $pdf->inline();
    }
    private function esCamaPrestada($item)
    {
        $idPropietario = is_object($item->IdServicioPropietario) 
            ? $item->IdServicioPropietario->IdServicio 
            : $item->IdServicioPropietario;
        
        $idUbicacion = is_object($item->IdServicioUbicacionActual) 
            ? $item->IdServicioUbicacionActual->IdServicio 
            : $item->IdServicioUbicacionActual;
        
        return $idPropietario != $idUbicacion;
    }
}
