<?php

namespace Modules\Laboratorio\Http\Controllers\Reports;

use App\Exports\TriajeExport;
use Carbon\Carbon;
use Modules\Laboratorio\Http\Resources\ExamenesResource;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Laboratorio\Models\v1\Examen;

class ExamenesController extends Controller
{
    public function examanes(Request $request)
    {   
        $validator = Validator::make($request->all(), [
            'desdeFecha' => 'required|date',
            'hastaFecha' => 'required|date',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $desdeFecha = Carbon::parse($request->desdeFecha)->startOfDay();
        $hastaFecha = Carbon::parse($request->hastaFecha)->endOfDay();

        $query = Examen::with([
            'orden.paciente.TipoSexo',
            'orden.receta.estado',
            'orden.receta.puntoCarga',
            'orden.medico.empleado',
            'orden.servicio',
            'orden.servicio.tipoServicio',
            'plantilla', // Añadido para optimizar
            'area'       // Añadido para optimizar
        ])
        ->where('FechaCreacion', '>=', $desdeFecha->format('d-m-Y H:i'))
        ->where('FechaCreacion', '<=', $hastaFecha->format('d-m-Y H:i'))
        ->when($request->IdServicio, function($query) use($request) {
            return $query->whereHas('orden', function($q) use ($request) {
                $q->where('IdServicio', $request->IdServicio);
            });
        })
        ->when($request->BuscarPor == 'ApellidosNombres' && $request->BuscarTexto, function($q) use ($request) {
            $value = str_replace(' ', '', $request->BuscarTexto);
            $q->whereHas('orden.paciente', function($subQuery) use ($value) {
                $subQuery->whereRaw("
                    REPLACE( CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre, SegundoNombre, TercerNombre), ' ', '' ) LIKE ? ", ["%{$value}%"]);
            });
        })

        ->when($request->BuscarPor == 'NroDocumento' && $request->BuscarTexto, function($q) use ($request) {
            $q->whereHas('orden.paciente', function($subQuery) use ($request) {
                $subQuery->where('NroDocumento', 'like', '%' . $request->BuscarTexto . '%');
            });
        })

        ->when($request->BuscarPor == 'NroCuenta' && $request->BuscarTexto, function($q) use ($request) {
            $q->whereHas('orden', function($subQuery) use ($request) {
                $subQuery->where('id_atencion', 'like', '%' . $request->BuscarTexto . '%');
            });
        })
        ->orderByDesc('FechaCreacion');

        if($request->format == 'excel') {
            $examenes = $query->get(); // <-- Cambio crucial aquí
            
            $view = view('laboratorio::reports.excel.examenes', ['examenes' => $examenes]);
            return Excel::download(new TriajeExport($view), 'Exámenes_Laboratorio.xlsx');
        } 
        // Para vista normal: mantener paginación
        else {
            $examenes = $query->paginate($request->itemsPerPage ?? 10);
            return ExamenesResource::collection($examenes);
        }
    }
}