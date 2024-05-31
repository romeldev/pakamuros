<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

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
        $data['Paciente'] = $paciente;
        $atenciones = Atencion::with(['tipoServicio','servicioIngreso','atencionDiagnosticos','atencionCe'])
                                ->where('IdPaciente',$paciente->IdPaciente)
                                ->orderBy('FechaIngreso')
                                ->orderBy('HoraIngreso')
                                ->get();
        $data['Atenciones'] = $atenciones;
        //dd($paciente);
        return response()->json($data);
        
    }

    /*public function buscarPacienteNN(Request $request){

        $data = Atencion::where('IdCuentaAtencion',$request->IdCuentaAtencion)->first();
        return PacienteNNResource::make($data);
    }

    public function buscarPacientePorHc(Request $request){

        $data = Paciente::where('NroDocumento',$request->NroHistoriaClinica)->first();
        return response()->json($data);

    }*/
    
}
