<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use App\Services\Procedure;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\Paciente;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ArchivoClinico\Http\Resources\PacienteNNResource;

class PacienteNNController extends Controller
{   

    public function asignarCuenta(Request $request){

        DB::connection('sigh')->beginTransaction();
        try {

            $atencion = Atencion::where('IdCuentaAtencion',$request->IdCuentaAtencion)->first();
            $cama     = Cama::where('IdPaciente',$atencion->IdPaciente);
            $IdCama = isset($cama->IdCama) ? $cama->IdCama : 0;

            $pacienteNew = Paciente::where('NroDocumento',$request->NroHistoriaClinica)->first();
            Procedure::ActualizaIdPacienteEnTodasLasTablasSegunNroCuenta($pacienteNew->IdPaciente, $atencion->IdCuentaAtencion, $atencion->IdAtencion, $IdCama);
            Auditoria::AgregarV( auth()->id(), Auditoria::MODIFICAR, $atencion->IdAtencion, 'Atenciones',NULL, deviceName(), 'Cambia Pac. NN con ID'.$atencion->IdPaciente.' a ID'.$pacienteNew->IdPaciente );

            DB::connection('sigh')->commit();
            return response(['data' => true]);

        } catch (\Exception $e) {

            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);

        }
        
    }

    public function buscarPacienteNN(Request $request){

        $data = Atencion::where('IdCuentaAtencion',$request->IdCuentaAtencion)->first();
        return PacienteNNResource::make($data);
    }

    public function buscarPacientePorHc(Request $request){

        $data = Paciente::where('NroDocumento',$request->NroHistoriaClinica)->first();
        return response()->json($data);

    }
    
}
