<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Classes\RENIEC;
use App\SIGH\SIGHCommon\Paciente;
use App\SIGH\SIGHNegocios\PacienteAdmin;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\PacienteRequest;
use Modules\Emergencia\Http\Resources\PacienteDetalleAtencionResource;
use Modules\Emergencia\Http\Resources\PacienteDetalleResource;
use Modules\Emergencia\Http\Resources\PacienteInfoResource;
use Modules\Emergencia\Http\Resources\PacienteResource;
use sghTipoNumeracionDeNroHistoria;

class PacienteController extends Controller
{
    public function index(Request $request)
    {
        $itemsPerPage = $request->itemsPerPage?? 10;
        $query = Paciente::with(['historia', 'tipoNumeracionHistoria']);

        if($request->NroDocumento) $query->where('NroDocumento', $request->NroDocumento);
        if($request->NroHistoriaClinica) $query->where('NroHistoriaClinica', $request->NroHistoriaClinica);
        if($request->AppelidosNombres){
            $ApellidosNombres = str_replace(' ', '', $request->AppelidosNombres);
            $query->whereRaw("CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre) like '%$ApellidosNombres%'");
        }

        $data = $query->orderBy('ApellidoPaterno')
            ->orderBy('ApellidoMaterno')
            ->orderBy('PrimerNombre')
            ->paginate($itemsPerPage);

        return PacienteResource::collection($data);
    }

    public function store(PacienteRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $paciente = new PacienteAdmin();
            $paciente->saveData($request);
            // dd('paciente creado', $paciente);
            // return new PacienteResource($paciente);
            DB::connection('sigh')->commit();
            return new PacienteResource($paciente);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Paciente $paciente)
    {
        return new PacienteDetalleResource($paciente);
    }

    public function info(Paciente $paciente)
    {
        return new PacienteInfoResource($paciente);
    }

    public function showInAtencion(Paciente $paciente)
    {
        return new PacienteDetalleAtencionResource($paciente);
    }

    public function update(PacienteRequest $request, Paciente $paciente)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $paciente->saveData($request);
            // return new PacienteResource($paciente);
            DB::connection('sigh')->commit();
            return new PacienteResource($paciente);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Request $request, $IdEstancia)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // return response()->json([ 'deleted' => true ]);
            DB::connection('sigh')->commit();
            return response()->json([ 'deleted' => true ]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function buscarReniecLocal(Request $request)
    {
        $request->validate([
            'IdDocIdentidad' => 'required',
            'NroDocumento' => 'required',
        ]);

        $persona = Paciente::where([
            'IdDocIdentidad' => $request->IdDocIdentidad,
            'NroDocumento' => $request->NroDocumento,
        ])->first();

        if($persona) {
            $data = [ 'status' => true, 'source' => 'LOCAL', 'data' => $persona->toArray() ];
        }else {
            $persona = (array) RENIEC::searchDNI($request->NroDocumento);
            if(count($persona)) {
                $data = ['status' => true, 'source' => 'RENIEC', 'data' => $persona ];
            }else {
                $data = [ 'status' => true, 'source' => null, 'data' => null ];
            }
        }

        return response()->json($data);
    }
}
