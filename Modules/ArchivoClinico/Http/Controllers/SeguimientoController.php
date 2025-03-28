<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ArchivoClinico\Http\Resources\SeguimientoAtencionResource;
use Modules\ArchivoClinico\Http\Resources\SeguimientoPacienteResource;

class SeguimientoController extends Controller
{   

    public function listHistoriaClinica(Request $request){

        $paciente = Paciente::with(['datosAdicionales','tipoNumeracion'])
                                ->when($request->PacienteId, function($q, $value){
                                    $q->where('IdPaciente', $value);
                                })
                                ->when($request->NroHistoria, function($q, $value){
                                    $q->where('NroDocumento', $value);
                                })
                                ->when($request->NroArchivo, function($q, $value){
                                    $q->where('NroHistoriaClinica', $value);
                                })
                                ->whereIn('IdTipoNumeracion',[1,2,3])
                                ->first();
        $data['Paciente'] = $paciente ? SeguimientoPacienteResource::make($paciente) : null;
        
        if($paciente){
            $atenciones = Atencion::with(['tipoServicio','servicioIngreso','atencionCe'])
                                ->where('IdPaciente',$paciente->IdPaciente)
                                ->where('idEstadoAtencion','<>',EstadoAtencion::ANULADO)
                                // ->whereDate('FechaIngreso', '<=', now()->format('Y-m-d')) // 2025-03-24
                                // ->orderBy('IdCuentaAtencion','desc')
                                ->orderBy('FechaIngreso','desc')
                                ->orderBy('HoraIngreso','desc')
                                // ->limit(20)
                                // ->get();
                                ->paginate($request->itemsPerPage?? 10);
            $data['Atenciones'] = SeguimientoAtencionResource::collection($atenciones);
            $data['meta'] = [
                'total' => $atenciones->total(),
                'per_page' => $atenciones->perPage(),
                'current_page' => $atenciones->currentPage(),
                'last_page' => $atenciones->lastPage(),
            ];
        }
        
        return response()->json($data);
        
    }
    
}
