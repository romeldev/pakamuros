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
        DB::beginTransaction();
        try {
            $consentimiento = Consentimiento::store($request);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
        return response()->json('Ok', 200);
    }

        public function update(ConsentimientoRequest $request, Consentimiento $consentimiento)
        {
            DB::beginTransaction();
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

                DB::commit();
                return new ConsentimientoResource($consentimiento);
            } catch (\Exception $e) {
                DB::rollBack();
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
        DB::beginTransaction();
        try {
            $deleted = $consentimiento->deleteData();
            DB::commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::rollBack();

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
        // public function detalle_testigo($id){

        //     DB::beginTransaction();

        //     try {
        //         // Obtener el registro de Consentimientos
        //         $consentimiento = Consentimiento::find($id);
        //         dd($id);

        //         // Verificar si el consentimiento existe
        //         if (!$consentimiento) {
        //             throw new \Exception("El consentimiento con ID $id no existe.");
        //         }

        //         // Decodificar la cadena JSON de testigo_id
        //         $testigosIds = json_decode($id->testigo_id);


        //         // Eliminar el ID específico del testigo
        //         // Supongamos que queremos eliminar el testigo con ID 2
        //         $testigoIdAEliminar = 2;
        //         $key = array_search($testigoIdAEliminar, $testigosIds);
        //         if ($key !== false) {
        //             unset($testigosIds[$key]);
        //         }

        //         // Codificar nuevamente la matriz en formato JSON
        //         $consentimiento->testigo_id = json_encode(array_values($testigosIds));

        //         // Guardar los cambios en el registro de Consentimientos
        //         $consentimiento->save();

        //         // Confirmar la transacción si la operación fue exitosa
        //         DB::commit();

        //         return response()->json(['response' => 'success','message' => 'Testigo eliminado correctamente']);
        //     } catch (\Exception $e) {
        //         // Revertir la transacción en caso de error
        //         DB::rollBack();

        //         // Devolver una respuesta JSON con el mensaje de error
        //         return response()->json(['response' => 'error','message' => $e->getMessage()]);
        //     }
        // }
        public function detalle_testigo($id){

            DB::beginTransaction();
        
            try {
                // Obtener el registro de Consentimientos
                $consentimiento = Consentimiento::find($id);
        
                // Verificar si el consentimiento existe
                if (!$consentimiento) {
                    throw new \Exception("El consentimiento con ID $id no existe.");
                }
        
                // Decodificar la cadena JSON de testigo_id del consentimiento
                $testigosIds = json_decode($consentimiento->testigo_id);
        
                // Eliminar el ID específico del testigo
                // Supongamos que queremos eliminar el testigo con ID 2
                $testigoIdAEliminar = 2;
                $key = array_search($testigoIdAEliminar, $testigosIds);
                if ($key !== false) {
                    unset($testigosIds[$key]);
                }
        
                // Codificar nuevamente la matriz en formato JSON
                $consentimiento->testigo_id = json_encode(array_values($testigosIds));
        
                // Guardar los cambios en el registro de Consentimientos
                $consentimiento->save();
        
                // Confirmar la transacción si la operación fue exitosa
                DB::commit();
        
                return response()->json(['response' => 'success','message' => 'Testigo eliminado correctamente']);
            } catch (\Exception $e) {
                // Revertir la transacción en caso de error
                DB::rollBack();
        
                // Devolver una respuesta JSON con el mensaje de error
                return response()->json(['response' => 'error','message' => $e->getMessage()]);
            }
        }
}
