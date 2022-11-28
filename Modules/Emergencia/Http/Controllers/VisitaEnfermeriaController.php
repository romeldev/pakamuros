<?php

namespace Modules\Emergencia\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\RecetaDetalle;
use App\SIGH\Models\Common\RecetaDetalleView;
use App\SIGH\Models\Enfermeria\Variable;
use App\SIGH\Models\Enfermeria\Visita;
use App\SIGH\Models\Facturacion\PuntoCarga;
use App\SIGH\Negocios\VisitaAdmin;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\VisitaRequest;
use Modules\Emergencia\Http\Resources\TratamientoDosisResource;
use Modules\Emergencia\Http\Resources\VisitaAtencionResource;
use Modules\Emergencia\Http\Resources\VisitaMedicamentoResource;
use Modules\Emergencia\Http\Resources\VisitaResource;

class VisitaEnfermeriaController extends Controller
{
    public function index(Request $request, $IdCuenta)
    {

        $items = Visita::where('IdCuentaAtencion', $IdCuenta)->with([
            'servicio',
            'empleado',
            // 'variables.catalogoVariable',
            // 'valoresCombo',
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
            return new VisitaResource($visita);
            DB::connection('sigh')->commit();
            return new VisitaResource($visita);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(VisitaRequest $IdCuenta, $IdVisita)
    {
        $visita = VisitaAdmin::firstWhere([
            'IdCuentaAtencion' => $IdCuenta,
            'IdVisita' => $IdVisita,
        ]);
        return new VisitaResource($visita);
    }

    public function update(VisitaRequest $request, $IdCuenta, $IdVisita)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $visita = VisitaAdmin::where([
                'IdCuentaAtencion' => $IdCuenta,
                'IdVisita' => $IdVisita,
            ])->first();

            $visita->saveData($request);
            return new VisitaResource($visita);
            DB::connection('sigh')->commit();
            return new VisitaResource($visita);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy($IdCuenta, $IdVisita)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $visita = VisitaAdmin::firstWhere([
                'IdCuentaAtencion' => $IdCuenta,
                'IdVisita' => $IdVisita,
            ]);
            $visita->deleteData();
            // return response()->json([ 'deleted' => true ]);
            DB::connection('sigh')->commit();
            return response()->json([ 'deleted' => true ]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getDataSV($IdCuenta)
    {
        $parametros = collect([
            [ 'IdVariable' => 1, 'Texto' => 'Frec. Cardiaca', 'Ref' => 'chartFC' ],
            [ 'IdVariable' => 2, 'Texto' => 'Frec. Respiratoria', 'Ref' => 'chartFR' ],
            [ 'IdVariable' => 4, 'Texto' => 'Temperatura', 'Ref' => 'chartTemp' ],
            [ 'IdVariable' => 5, 'Texto' => 'Peso', 'Ref' => 'chartPeso' ],
            [ 'IdVariable' => 6, 'Texto' => 'STO2', 'Ref' => 'chartSto2' ],
            [ 'IdVariable' => 7, 'Texto' => 'Glucosa', 'Ref' => 'chartGlucosa' ],
        ]);

        $variables = Variable::where('IdCuentaAtencion', $IdCuenta)
            ->whereIn('IdVariable', $parametros->pluck('IdVariable')->toArray())
        ->orderBy('IdVisita')->get();

        $visitasId = $variables->pluck('IdVisita')->unique()->values()->toArray();

        foreach($parametros as $key => $parametro)
        {
            $parametro['visitas'] = $visitasId;
            $parametro['valores'] = $variables->where('IdVariable', $parametro['IdVariable'])->pluck('VariableDato')->toArray();
            $parametros[$key] = $parametro;
        }

        return response()->json([
            'parametros' => $parametros,
        ]);
        return $variables;
    }

    public function adminMedicamentos(Request $request, $IdCuenta)
    {
        $atencion = Atencion::findCuenta($IdCuenta);

        $tratamientos = [];

        // si hay visita devolver su tratamiento
        if($IdVisita = $request->IdVisita){
            $visita = $atencion->visitas()
                ->with('tratamientosDosis.item')
                ->firstWhere('IdVisita', $IdVisita);

            $tratamientos = $visita->tratamientosDosis;
        }else {
            $itemsDespachados = RecetaDetalleView::whereHas('receta', function($query) use($IdCuenta) {
                return $query->where('IdCuentaAtencion', $IdCuenta)
                        ->where('IdPuntoCarga', PuntoCarga::FARMACIA)
                        ->where('IdEstado', RecetaDetalle::ESTADO_DESPACHADO)
                        ->whereDate('FechaReceta', '<=', now())
                        ;
            })
            ->whereNotNull('idDosisRecetada')
            ->whereNotNull('CantidadDespachada')
            ->with(['receta.medico.empleado', 'estadoDetalle'])
            ->get();

            dd('generar tratamiento');
    

        }

        return TratamientoDosisResource::collection($tratamientos);
        // return VisitaMedicamentoResource::collection($items);
    }
}
