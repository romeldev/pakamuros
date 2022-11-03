<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHModels\Enfermeria\Visita;
use App\SIGH\SIGHNegocios\VisitaAdmin;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\VisitaRequest;
use Modules\Emergencia\Http\Resources\VisitaAtencionResource;
use Modules\Emergencia\Http\Resources\VisitaResource;

class VisitaController extends Controller
{
    public function index(Request $request, $IdCuenta)
    {
        $items = Visita::where('IdCuentaAtencion', $IdCuenta)->with([
            'servicio',
            'empleado',
            'variables.catalogoVariable',
            'valoresCombo',
        ])->orderBy('FechaHoraVisita', 'desc')->get();

        $atencion = Atencion::firstWhere('IdCuentaAtencion', $IdCuenta);

        $data['items'] = VisitaResource::collection($items);
        $data['atencion'] = new VisitaAtencionResource($atencion);

        return response()->json($data);
    }

    public function store(VisitaRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $visita = (new VisitaAdmin())->saveData($request);
            // return new VisitaResource($visita);
            DB::connection('sigh')->commit();
            return new VisitaResource($visita);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(VisitaRequest $visita)
    {
        return new VisitaResource($visita);
    }

    public function update(VisitaRequest $request, $IdCuenta, $IdVisita)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $visita = VisitaAdmin::firstWhere([
                'IdVisita' => $IdVisita,
                'IdCuentaAtencion' => $request->IdCuenta,
            ]);

            $visita->saveData($request);
            // return new VisitaResource($visita);
            DB::connection('sigh')->commit();
            return new VisitaResource($visita);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(VisitaAdmin $visita)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $visita->delete();
            return response()->json([ 'deleted' => $deleted ]);
            DB::connection('sigh')->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
