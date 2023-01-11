<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\RecetaDetalle;
use App\SIGH\Models\Common\VisitaMedica;
use App\SIGH\Negocios\VisitaMedicaAdmin;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\VisitaMedicaRequest;
use Illuminate\Support\Facades\Validator;
use Modules\Emergencia\Http\Resources\RecetaPreviaDetalleResource;
use Modules\Emergencia\Http\Resources\RecetaPreviaResource;
use Modules\Emergencia\Http\Resources\VisitaMedicaResource;

class VisitaMedicaController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required',
            'SecuenciaEstancia' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = VisitaMedica::where([
            'IdAtencion' => $request->IdAtencion,
            'SecuenciaEstancia' => $request->SecuenciaEstancia,
        ])->with([
            'medico',
            'servicio',
        ])
        ->orderBy('Fecha', 'desc')
        ->get();
        return VisitaMedicaResource::collection($data);
    }

    public function store(VisitaMedicaRequest $request)
    {
        DB::beginTransaction();
        try {
            $visitaMedica = (new VisitaMedica())->saveData($request);
            // return new VisitaMedicaResource($visitaMedica);
            DB::commit();
            return new VisitaMedicaResource($visitaMedica);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(VisitaMedicaRequest $request, $IdVisitaMedica)
    {
        DB::beginTransaction();
        try {
            $visitaMedica = VisitaMedicaAdmin::find($IdVisitaMedica);
            $visitaMedica->saveData($request);
            // return new VisitaMedicaResource($visitaMedica);
            DB::commit();
            return new VisitaMedicaResource($visitaMedica);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(VisitaMedica $visitaMedica)
    {
        $data = new VisitaMedicaResource($visitaMedica);
        return $data;
    }

    public function destroy($IdVisitaMedica)
    {
        DB::beginTransaction();
        try {
            $visitaMedica = VisitaMedicaAdmin::find($IdVisitaMedica);
            $visitaMedica->deleteData();
            // return response()->json(['deleted' => true]);
            DB::commit();
            return response()->json(['deleted' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function recetasPrevias(Request $request, VisitaMedica $visitaMedica)
    {
        $visitaMedicaAnterior = VisitaMedica::where('IdVisitaMedica', '<>', $visitaMedica->IdVisitaMedica)
        ->orderBy('IdVisitaMedica', 'desc')
        ->first();

        if($visitaMedicaAnterior){


            $visitaRecetas = $visitaMedicaAnterior->visitaRecetas()
                ->with([
                    'medico',
                    'servicio',
                    'estado',
                    'puntoCarga',
                ])
                ->orderBy('idReceta', 'desc')
                ->get();
            return RecetaPreviaResource::collection($visitaRecetas);
        }else {
            // si es la primera visita consultar las recetas de la consulta
            $atencionRecetas = $visitaMedica->atencion->recetas()->whereNull('IdVisitaMedica')
                ->with([
                    'medico',
                    'servicio',
                    'estado',
                    'puntoCarga',
                ])
                ->orderBy('idReceta', 'desc')
                ->get();
            return RecetaPreviaResource::collection($atencionRecetas);
        }
    }

    public function recetaPreviaDetalle(VisitaMedica $visitaMedica, $IdReceta)
    {
        //TODO: cargar con resultados
        $data = RecetaDetalle::where('idReceta', $IdReceta)->with([
            'diagnostico', 'via', 'dosis',
        ])->get();
        return RecetaPreviaDetalleResource::collection(($data));
    }

    public function generateIndicaciones(VisitaMedica $visitaMedica)
    {
        dd('generateIndicaciones');
    }

    public function updateIndicaciones(VisitaMedica $visitaMedica)
    {
        dd('updateIndicaciones');
    }
}
