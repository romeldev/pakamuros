<?php

namespace Modules\Laboratorio\Http\Controllers\v1;

use App\Events\Laboratorio\OrdenEvent;
use App\Models\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Laboratorio\Http\Resources\v1\OrdenListResources;
use Modules\Laboratorio\Models\v1\Examen;
use Modules\Laboratorio\Models\v1\Orden;
use Illuminate\Support\Facades\Cache;
use Modules\Laboratorio\Http\Requests\OrdenStoreRequest;

class OrdenController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getData($request);
        $data = $query->paginate($request->per_page);

        return OrdenListResources::collection($data);
    }

    public function store(OrdenStoreRequest $request)
    {
        try {
            DB::beginTransaction();
            $orden = (new Orden())->saveData($request);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
        return response()->json('Ok');
    }

    public function update(Request $request, Orden $orden)
    {
        try {
            DB::beginTransaction();
            $orden->updateExamenes($request->examenes);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
        return response()->json('Ok');
    }

    public function destroy(Orden $orden)
    {
        $user = auth()->user();
        $id = $orden->IdOrdenLaboratorio;
        $ordenRes = OrdenListResources::make($orden)->resolve();
        $event = new OrdenEvent($id, "Eliminar", auth()->id());
        DB::beginTransaction();
        try {
            $identificador = $orden->interLabCabecera->identificador;
            if ($orden->Estado === "Completado" && !$user->canCargo("Respons.Laboratorio")) {
                throw new \Exception("No tienes permisos para eliminar una orden completada");
            }
            $examenesValidos = Examen::where('IdOrdenLaboratorio', $id)->whereNotNull('IdEmpleadoValido')->count();
            if ($examenesValidos > 0 && !$user->canCargo("Respons.Laboratorio")) {
                throw new \Exception("No se puede eliminar una orden con examenes validados");
            }
            // REVERTIR ESTADO DE RECETA
            $orden->revertirReceta();
            $examenes = Examen::with(['Pruebas', 'Area', 'Valido' => function ($query) {
                $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
            }])
                ->withCount('Pruebas')
                ->where('IdOrdenLaboratorio', $id)
                ->orderBy('pruebas_count', 'asc')
                ->get();

            $examenesGrouped = $examenes->groupBy('Area.Nombre');
            $examenesPurged = Examen::purgarDataParaAuditoria($examenesGrouped);
            $js_detalles = json_encode(['orden' => $ordenRes, 'examenes' => $examenesPurged]);
            Auditoria::Registrar($user->IdEmpleado, 'OrdenesLaboratorio', 'Eliminar', $id, $js_detalles);
            DB::delete("delete from Pruebas where EXISTS (select IdExamen from Examenes WHERE IdExamen = Pruebas.IdExamen AND IdOrdenLaboratorio = $id)");
            // DB::delete("delete from Pruebas where IdExamen in (select IdExamen from Examenes WHERE IdOrdenLaboratorio = '$id')");
            DB::delete("delete from Examenes WHERE child = 1 and IdOrdenLaboratorio = '$id'");
            DB::delete("delete from Examenes WHERE child = 0 and IdOrdenLaboratorio = '$id'");
            DB::delete("delete from InterLabDetalle WHERE identificador = '$identificador'");
            DB::delete("delete from InterLabCabecera WHERE num_orden = '$id'");
            DB::delete("delete from OrdenesLaboratorio WHERE IdOrdenLaboratorio = '$id'");
            Cache::forget('OL.ExamenesPorIdOL.' . $id);
            $orden->delete();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
        event($event);
        return response()->json($ordenRes);
    }

    public function asociarPago(Request $request)
    {
        $request->validate([
            'IdOrden' => 'required|integer',
            'Serie' => 'required',
            'Numero' => 'required'
        ]);
        $serie = $request->Serie;
        $numero = cajaDocNumeroFormat($request->Numero);
        $comprobante = CajaComprobantePago::where('NroSerie', $serie)
            ->where('NroDocumento', $numero)
            ->first();
        if (!$comprobante) {
            throw new \Exception('Comprobante no encontrado');
        }
        $exits = Orden::where('CodigoReferencia', $comprobante->ComprobanteFMT)->where('TipoReferencia', 'N° Boleta')->first();
        if ($exits) {
            throw new \Exception('Comprobante registrado en otra orden de laboratorio');
        }
        $orden = Orden::find($request->IdOrden);
        $orden->CodigoReferencia = $comprobante->ComprobanteFMT;
        $orden->TipoReferencia = 'N° Boleta';
        $orden->Estado = 'Ingresado';
        $orden->save();
        event(new OrdenEvent($orden->IdOrdenLaboratorio, "ActualizoImpresion", auth()->id()));
        return response()->json([
            'message' => 'Pago asociado correctamente'
        ]);
    }

    private function getData($request)
    {
        $query = Orden::with([
            'TipoServicio',
            'Areas',
            'CustomViews',
            'FuenteFinanciamiento'
        ])
            ->orderBy('IdOrdenLaboratorio', 'desc');

        isset($request->Estado) && $query->where('Estado', $request->Estado);
        isset($request->hc) && $query->where('NroHistoriaClinica', $request->hc);
        isset($request->IdReceta) && $query->where('IdReceta', $request->IdReceta);
        isset($request->Cuenta) && $query->where('id_atencion', $request->Cuenta);
        isset($request->CodigoReferencia) && $query->where('CodigoReferencia', $request->CodigoReferencia);
        isset($request->ApellidosNombres) && $query->where('ApellidosNombres', 'like', '%' . $request->ApellidosNombres . '%');
        isset($request->fechaInicio) && $query->whereDate('fechaCreacion', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('fechaCreacion', '<=', $request->fechaFin);
        isset($request->IdArea) && $query->whereHas('Examenes', function ($q) use ($request) {
            $q->where('IdAreaLaboratorio', $request->IdArea);
        });

        return $query;
    }
}
