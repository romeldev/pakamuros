<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\Testigo;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\Common\Models\Consentimiento;
use App\SIGH\Models\ConsultaExterna\TriajeCe as Triaje;
use Modules\Common\Http\Requests\ConsentimientoRequest;
use Modules\ConsultaExterna\Http\Requests\TriajeRequest;
use Modules\Common\Http\Resources\ConsentimientoResource;
use Modules\ConsultaExterna\Http\Resources\TriajeResource;
use Modules\ConsultaExterna\Http\Resources\TriajeShowResource;
use Modules\ConsultaExterna\Http\Resources\TriajeAtencionResource;
use Modules\ConsultaExterna\Http\Resources\TriajePacienteResource;
use Modules\ConsultaExterna\Http\Requests\TriajeBuscarCuentaRequest;

class ConsentimientoController extends Controller
{
    // public function index(Request $request)
    // {
    //     $query = Triaje::with([
    //         'Paciente',
    //         'Atencion.ServicioIngreso',
    //         'Atencion.FuenteFinanciamiento',
    //         'Atencion.DatosAdicionales.SisFiliacion.EstablecimientoAdscrito',
    //     ])
    //     ->whereNotNull('TriajeFecha')
    //     ->has('atencion')
    //     ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($query) use($request) {
    //         $query->whereHas('Atencion', function($query) use($request) {
    //             $query->where('IdCuentaAtencion', $request->BuscarTexto);
    //         });
    //     })
    //     ->when($request->BuscarPor=='NumeroHistoria' && $request->BuscarTexto, function($query) use($request) {
    //         $query->whereHas('Atencion.Paciente', function($query) use($request) {
    //             $query->where('NroDocumento', $request->BuscarTexto);
    //         });
    //     })
    //     ->when($request->BuscarPor=='NumeroArchivo' && $request->BuscarTexto, function($query) use($request) {
    //         $query->whereHas('Atencion.Paciente', function($query) use($request) {
    //             $query->where('NroHistoriaClinica', $request->BuscarTexto);
    //         });
    //     })
    //     ->when($request->BuscarPor=='ApellidosNombres' && $request->BuscarTexto, function($query) use($request) {
    //         $query->whereHas('Atencion.Paciente', function($query) use($request) {
    //             $name = str_replace(' ', '', trim($request->BuscarTexto));
    //             return $query->whereRaw("RTRIM(CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre, SegundoNombre)) like '%$name%'");
    //         });
    //     })
    //     ->when($request->Fecha, function($query) use($request) {
    //         return $query->whereDate('TriajeFecha', $request->Fecha);
    //     })
    //     ;

    //     $data = $query->latest('TriajeFecha')
    //         ->paginate($request->itemsPerPage);

    //     return TriajeResource::collection($data);
    // }

    //     public function index(Request $request)
    // {
    //     // Obtener todos los consentimientos con sus respectivos pacientes
    //     $consentimientos = Consentimiento::with('paciente')->get();
    //     // ->paginate($request->itemsPerPage);

    //     return Consentimiento::collection($data);

    //     // Retornar la vista con los datos
    //     // return view('ruta_de_la_vista', compact('consentimientos'));

  
    // }
    // public function index(Request $request)
    // {
    //     $data = Consentimiento::query()
            
    //         ->paginate($request->itemsPerPage?? 10);
            

        
    //     return ConsentimientoResource::collection($data);
    // }

        //     public function index(Request $request)
        // {
        //     $data = Consentimiento::query()
        //     ->when($request->BuscarPor == 'NroHistoria' && $request->BuscarTexto, function ($query) use ($request) {
        //         $query->whereHas('paciente', function ($query) use ($request) {
        //             $query->where('NroHistoriaClinica', $request->BuscarTexto);
        //         });
        //     })
        //     ->paginate($request->itemsPerPage ?? 10);
    
        // return ConsentimientoResource::collection($data);
        // }
        public function index(Request $request)
        {
            // Start with querying Consentimiento model
            $query = Consentimiento::query();
        
            // Include the relationship with Paciente model
            $query->with('paciente');
        
            // Conditional search based on NroHistoria
            $query->when($request->NroHistoria, function($q, $value) {
                $q->whereHas('paciente', function($q) use ($value) {
                    $q->where("NroHistoriaClinica", "like", "%{$value}%");
                });
            });
        
            // Paginate the results
            $data = $query->paginate($request->itemsPerPage ?? 10);
            
            // Return the collection of Consentimiento resources
            return ConsentimientoResource::collection($data);
        }
  
    public function store(ConsentimientoRequest $request)
    {
        DB::connection('sisjaen')->beginTransaction();
        try {
           
            $consentimiento = Consentimiento::store($request);
            DB::connection('sisjaen')->commit();
        } catch (\Throwable $th) {
            DB::connection('sisjaen')->rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
        return response()->json('Ok', 200);
    }

    // public function update(TriajeRequest $request, Triaje $triaje)
    // {
    //     DB::connection('sigh_ext')->beginTransaction();
    //     try {
    //         $triaje->saveData($request);
    //         auditoria(Triaje::tableName(), $triaje->idAtencion, Auditoria::MODIFICAR, "IdAtencion: $triaje->idAtencion");
    //         // return new TriajeShowResource($triaje);
    //         DB::connection('sigh_ext')->commit();
    //         return new TriajeShowResource($triaje);
    //     } catch (\Exception $e) {
    //         DB::connection('sigh_ext')->rollBack();
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }

    //     public function update(ConsentimientoRequest $request, Consentimiento $consentimiento)
    // {
    //     DB::connection('sisjaen')->beginTransaction();
    //     try {
    //         $consentimiento->saveData($request);
           
    //         DB::connection('sisjaen')->commit();
    //         return new ConsentimientoResource($consentimiento);
    //     } catch (\Exception $e) {
    //         DB::connection('sisjaen')->rollBack();
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }

        public function update(ConsentimientoRequest $request, Consentimiento $consentimiento)
        {
            DB::connection('sisjaen')->beginTransaction();
            try {
                // Actualizar los datos del consentimiento
                $consentimiento->saveData($request);
                
                // Actualizar los datos del testigo si existe en la solicitud
                if ($request->has('testigo')) {
                    $testigoData = $request->input('testigo');
                    $testigo = Testigo::findOrNew($testigoData['id']);
                    $testigo->fill($testigoData);
                    $testigo->save();
                }
                
                DB::connection('sisjaen')->commit();
                return new ConsentimientoResource($consentimiento);
            } catch (\Exception $e) {
                DB::connection('sisjaen')->rollBack();
                return response()->json($e->getMessage(), 500);
            }
    }


    public function show(Consentimiento $consentimiento)
    {
        $id = $consentimiento->id; //id del registro
        $consentimiento = Consentimiento::find($id);
        return new ConsentimientoResource($consentimiento);
    }

    public function destroy(Consentimiento $consentimiento)
    {
        DB::connection('sisjaen')->beginTransaction();
        try {
            $deleted = $consentimiento->deleteData();
            // auditoria(Triaje::tableName(), $triaje->idAtencion, Auditoria::ELIMINAR, "IdAtencion: $triaje->idAtencion");
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection('sisjaen')->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection('sisjaen')->rollBack();

            return response()->json($e->getMessage(), 500);
        }
    }

    public function buscarAtencionCuenta(TriajeBuscarCuentaRequest $request)
    {
        $atencion = Atencion::firstWhere('IdCuentaAtencion', $request->IdCuenta);

        $triaje = ($atencion && $atencion->atencionCe->NroHistoriaClinica)? $atencion->atencionCe: null;

        $paciente = $atencion? $atencion->paciente: null;

        return response()->json( [
            'atencion' => $atencion? new TriajeAtencionResource($atencion): null,
            'paciente' => $paciente? new TriajePacienteResource($paciente): null,
            'triaje' => $triaje,
        ]);
    }

    // public function buscarAtencionPacientee(Paciente $paciente)
    // {
    //     $atencion = $paciente->atenciones()
    //     // ->where('IdTipoServicio', TipoServicio::CONSULTORIOS_EXTERNA)
    //     ->latest('IdAtencion')
    //     ->first();

    //     // $triaje = ($atencion && $atencion->atencionCe->NroHistoriaClinica)? $atencion->atencionCe: null;

    //     // $paciente = $atencion? $atencion->paciente: null;

    //     return response()->json( [
    //         // 'atencion' => $atencion? new TriajeAtencionResource($atencion): null,
    //         'paciente' => $paciente? new TriajePacienteResource($paciente): null,
    //         'triaje' => $triaje,
    //     ]);
    // }
        public function buscarAtencionPaciente(Paciente $paciente)
        {
            // Buscar los datos del paciente
            $datosPaciente = [
                'ApellidoPaterno' => $paciente->ApellidoPaterno,
                'ApellidoMaterno' => $paciente->ApellidoMaterno,
                'PrimerNombre' => $paciente->PrimerNombre,
                'SegundoNombre' => $paciente->SegundoNombre,
                'TercerNombre' => $paciente->TercerNombre,
                'NroDocumento' => $paciente->NroDocumento,
                'NroHistoriaClinica' => $paciente->NroHistoriaClinica,
                // Agrega otras propiedades del paciente que necesites
            ];
        
            // Retornar los datos del paciente en formato JSON
            return response()->json([
                'paciente' => $datosPaciente,
            ]);
        }
}
