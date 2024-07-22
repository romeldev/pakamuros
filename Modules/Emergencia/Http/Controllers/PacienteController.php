<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Classes\MIGRATIONS;
use App\Classes\RENIEC;
use App\Services\Reniec as ServicesReniec;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\PacienteDatosAdd;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\TipoServicio;
use App\SIGH\Negocios\PacienteAdmin;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\PacienteRequest;
use Modules\Emergencia\Http\Resources\EpisodioClinicoResource;
use Modules\Emergencia\Http\Resources\EpisodiosClinicos;
use Modules\Emergencia\Http\Resources\PacienteAntecedentesResource;
use Modules\Emergencia\Http\Resources\PacienteDetalleAtencionResource;
use Modules\Emergencia\Http\Resources\PacienteInfoResource;
use Modules\Emergencia\Http\Resources\PacienteResource;
use Modules\Emergencia\Http\Resources\PacienteShowResource;
use Illuminate\Support\Facades\Validator;
use Modules\Emergencia\Http\Requests\PacienteAlergiaRequest;
use Modules\Emergencia\Http\Resources\BuscarPacienteResource;

class PacienteController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'NroHistoriaClinica' => 'nullable|numeric',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $query = Paciente::with(['DocIdentidad', 'TipoNumeracion', 'Sexo'])
        ->when($request->NroDocumento, function ($query) use ($request) {
            return $query->where('NroDocumento', $request->NroDocumento);
        })
        ->when($request->NroHistoriaClinica, function ($query) use ($request) {
            return $query->where('NroHistoriaClinica', $request->NroHistoriaClinica);
        })
        ->when($request->AppelidosNombres, function ($query) use ($request) {
            $ApellidosNombres = str_replace(' ', '', $request->AppelidosNombres);
            return $query->whereRaw("CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre) like '%$ApellidosNombres%'");
        });

        $data = $query->orderBy('ApellidoPaterno')
            ->orderBy('ApellidoMaterno')
            ->orderBy('PrimerNombre')
            ->paginate($itemsPerPage?? 10);

        return PacienteResource::collection($data);
    }

    public function store(PacienteRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $paciente = new PacienteAdmin();
            $paciente->saveData($request);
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
        return new PacienteShowResource($paciente);
    }

    public function info(Paciente $paciente)
    {
        return new PacienteInfoResource($paciente);
    }

    public function showInAtencion(Paciente $paciente)
    {
        return new PacienteDetalleAtencionResource($paciente);
    }

    public function update(PacienteRequest $request, PacienteAdmin $paciente)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $paciente->saveData($request);
            // return new PacienteResource($paciente);s
            DB::connection('sigh')->commit();
            return new PacienteResource($paciente);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Request $request, PacienteAdmin $paciente)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $paciente->deleteData();
            // return response()->json([ 'deleted' => true ]);
            DB::connection('sigh')->commit();
            return response()->json([ 'deleted' => true ]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function saveAlergias(PacienteAlergiaRequest $request, Paciente $paciente)
    {
        $paciente->update([
            'TieneAlergias' => $request->TieneAlergias,
            'Alergias' => $request->Alergias,
        ]);

        $data = $paciente->only('IdPaciente', 'TieneAlergias', 'Alergias');

        return response()->json(['data' => $data]);
    }

    public function getAntecedentes(Request $request, PacienteDatosAdd $paciente)
    {
        return new PacienteAntecedentesResource($paciente);
    }

    public function updateAntecedentes(Request $request, $IdPaciente)
    {
        $paciente = PacienteDatosAdd::updateOrCreate(['idPaciente' => $IdPaciente], [
            'antecedentes' => $request->Otros,
            'antecedAlergico' => $request->Alergico,
            'antecedObstetrico' => $request->Obstetrico,
            'antecedQuirurgico' => $request->Quirurgico,
            'antecedFamiliar' => $request->Familiar,
            'antecedPatologico' => $request->Patologico,
        ]);
        return new PacienteAntecedentesResource($paciente);
    }

    public function buscarReniecLocal(Request $request)
    {
        $request->validate([
            'IdDocIdentidad' => 'required',
            'NroDocumento' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->IdDocIdentidad == DocIdentidad::DNI && strlen($value) != 8) {
                        $fail('Cantidad de caracteres debe ser 8');
                    }
                },
            ],
        ]);

        $persona = Paciente::where([
            'IdDocIdentidad' => $request->IdDocIdentidad,
            'NroDocumento' => $request->NroDocumento,
        ])->first();
        
        if($persona) {
            $data = [ 'success' => true, 'source' => 'LOCAL', 'data' => $persona->toArray() ];
        }else {
            // $persona = (array) RENIEC::searchDNI($request->NroDocumento);
            // if(count($persona)) {
            //     $data = ['status' => true, 'source' => 'RENIEC', 'data' => $persona ];
            // }else {
            //     $data = [ 'status' => true, 'source' => null, 'data' => null ];
            // }
            if($request->IdDocIdentidad == DocIdentidad::DNI){
                $consulta = ServicesReniec::consulta($request->NroDocumento);
                if($consulta['success']) {
                    $persona = Paciente::fillFromReniec($consulta['data']);
                    // dd($persona);
                    $data = ['success' => true, 'source' => 'RENIEC', 'data' => new BuscarPacienteResource($persona) ];
                }else {
                    $data = [ 'success' => false, 'source' => null, 'message'=> $consulta['message'],  'data' => null ];

                }
            }else if($request->IdDocIdentidad == DocIdentidad::CARNET_EXT){
                return MIGRATIONS::consultaCarnetExt($request->NroDocumento);
            }else{
                $data = [ 'status' => false, 'source' => 'NINGUNO', 'message'=> 'Servicio de consulta no disponible', 'data' => null ];
            }
            
        }

        return response()->json($data);
    }

    public function getEpisodiosClinicos(Paciente $paciente)
    {
        $data = $paciente->episodioDetalles()
            ->with(['paciente', 'atencion.tipoServicio', 'episodio'])
            ->whereHas('Atencion', function($query){
                return $query->where('IdTipoServicio', TipoServicio::CONSULTORIOS_EMERGENCIA);
            })
            ->with([
                'Episodio',
                'Atencion.TipoServicio',
                'Atencion.ServicioEgreso',
                'Atencion.AtencionDiagnosticos.Diagnostico',
            ])
            ->orderBy('idEpisodio', 'desc')
            ->get();
        return EpisodioClinicoResource::collection($data);
    }
}
