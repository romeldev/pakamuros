<?php

namespace Modules\Common\Http\Controllers;

use App\SIGH\Models\Common\Paciente;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\PacienteReportadoRequest;
use Modules\Common\Http\Resources\PacienteReportadoResource;
use Modules\Common\Http\Resources\ReportarPacienteResource;
use Modules\Common\Models\PacienteReportado;
use Modules\Emergencia\Http\Resources\PacienteResource;

class PacienteReportadoController extends Controller
{

    public function index(Request $request)
    {   
        $data  = PacienteReportado::with(['usuarioCrea','usuarioResuelve'])
                                ->paginate($request->itemsPerPage);
        return PacienteReportadoResource::collection($data);
    }

    /*public function show(PacienteReportado $pacienteReportado)
    {
        return PacienteReportadoResource::make($pacienteReportado);
    }*/

    public function historialPaciente(Request $request ){
        //dd( $request->AllRecords);
        $idPaciente = $request->IdPaciente;
        $estado = strtolower($request->AllRecords) == 'true' ? [1,2,3] : [1,3];
        $historial = PacienteReportado::where('IdPaciente',$idPaciente)
                                        ->whereIn('Estado',$estado)
                                        ->get();
        
        return PacienteReportadoResource::collection($historial);
    }

    public function store(PacienteReportadoRequest $request)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            $data= (new PacienteReportado())->saveData($request);
            DB::connection('sigh')->commit();
            return new PacienteReportadoResource($data);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e, 500);
        }
       
    }

    public function update(PacienteReportadoRequest $request, PacienteReportado $pacienteReportado)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            $pacienteReportado->saveData($request);
            DB::connection('sigh')->commit();
            return new PacienteReportadoResource($pacienteReportado);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
    
    public function destroy(PacienteReportado $pacienteReportado)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $pacienteReportado->delete();
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function pacienteUpdate(Request $request){

        DB::connection('sigh')->beginTransaction();
        try {
            $paciente = tap(Paciente::find($request->IdPaciente))->update(['Reportado' => $request->Reportado]);
            DB::connection('sigh')->commit();
            return PacienteResource::make($paciente);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }

    }

    public function buscarPaciente(Request $request){

        $tipo = $request->TipoBusqueda;
        
        $paciente = Paciente::query();
        if ($tipo == 'ID') {
            $searchText = $request->IdPaciente;
            $data = $paciente->find($searchText);
            return ReportarPacienteResource::make($data);
        }
        
        
    }
}
