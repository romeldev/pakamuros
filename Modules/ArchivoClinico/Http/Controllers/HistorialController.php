<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use App\Services\Procedure;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ArchivoClinico\Http\Resources\PacienteNNResource;

class HistorialController extends Controller
{   

    public function searchHistorial(Request $request){

        DB::connection('sigh')->beginTransaction();
        try {
            $function = $request->function;
            return $this->$function($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
        
    }

    public function diagnostico(Request $request){
        //dd($request->all());
        $paciente = Paciente::where('NroDocumento', $request->NroHistoria)->first();
        //dd($paciente);
        /*$data = Atencion::with(['AtencionDiagnosticos.SubClasificacionDx'])
                            ->where('IdPaciente', $paciente->IdPaciente)
                            ->where('idEstadoAtencion','<>', EstadoAtencion::ANULADO)
                            ->get();
        dd($data);*/

        $data = AtencionDiagnostico::with([
                            'Diagnostico',
                            'SubClasificacionDx',
                            'Atencion' => function ($q) {
                                $q->select('IdAtencion', 'FechaIngreso');
                            }
                            ])
                            ->whereHas('Atencion', function ($q) use ($paciente) {
                                $q->where('IdPaciente', $paciente->IdPaciente)
                                ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO);
                            })
                            ->get()
                            ->map(function ($item) {
                                return [
                                    'Fecha' => $item->Atencion->FechaIngreso
                                                ? $item->Atencion->FechaIngreso->toDateString()
                                                : null,
                                    'IdAtencion' => $item->Atencion->IdAtencion,
                                    'Diagnostico' => $item->Diagnostico->Descripcion,
                                    'SubClasificacion' => $item->SubClasificacionDx->Descripcion ?? null,
                                ];
                            })
                            ->groupBy('Fecha');
            return response()->json($data);
            //return PacienteNNResource::make($data);
    }

    public function buscarPacientePorHc(Request $request){

        $data = Paciente::where('NroDocumento',$request->NroHistoriaClinica)->first();
        return response()->json($data);

    }
    
}
