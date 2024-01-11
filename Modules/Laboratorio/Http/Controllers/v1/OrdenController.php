<?php

namespace Modules\Laboratorio\Http\Controllers\v1;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Laboratorio\Http\Resources\v1\OrdenListResources;
use Modules\Laboratorio\Models\v1\Orden;

class OrdenController extends Controller
{
    public function index(Request $request)
    {
        $startTime = microtime(true);
        $query = $this->getData($request);
        $data = $query->paginate($request->per_page);
        $endTime = microtime(true);
        $tiempoEjecucion = $endTime - $startTime;
        dd($tiempoEjecucion, $query->toSql(), $data->toArray());



        return OrdenListResources::collection($data);
    }

    public function fixEstados(){
        $records = Orden::where('Estado', 'Procesando')
                    ->limit(100)
                    ->orderBy('IdOrdenLaboratorio', 'desc')
                    ->get();

        foreach ($records as $record) {
            $record->updateEstado();
        }

        return response()->json([
            'message' => 'Estados actualizados'
        ]);
    }

    private function getData($request)
    {
        $query = Orden::with([
            // 'TipoServicio',
            // 'Areas',
            // 'CustomViews'
        ])
            ->orderBy('IdOrdenLaboratorio', 'desc')
            ;

        isset($request->Estado) && $query->where('Estado', $request->Estado);
        isset($request->hc) && $query->where('NroHistoriaClinica', $request->hc);
        isset($request->ApellidosNombres) && $query->where('ApellidosNombres', 'like', '%' . $request->ApellidosNombres . '%');
        isset($request->fechaInicio) && $query->whereDate('fechaCreacion', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('fechaCreacion', '<=', $request->fechaFin);
        isset($request->IdArea) && $query->whereHas('Examenes', function ($q) use ($request) {
            $q->where('IdAreaLaboratorio', $request->IdArea);
        });

        return $query;
    }
}
