<?php

namespace Modules\Hospitalizacion\Http\Controllers;

use App\Models\Diagnostico;
use App\Models\Servicio;
use App\SIGH\Models\Common\Cama;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Hospitalizacion\Http\Resources\CamaDisponibleResource;

class CommonController extends Controller
{

    public function index(Request $request)
    {
        $func = $request->service;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    private function getMetaCRUDOrdenHosp(Request $request)
    {
        $meta['servicios'] = Servicio::orderBy('Nombre')->DisplaySelect();
        $meta['medicos'] = User::IsMedico()->Activo()->DisplaySelect();
        //$meta['diagnosticos'] = Diagnostico::DisplaySelect();

        return response()->json($meta);
    }

    private function getCamasDisponibles(Request $request)
    {
        $camas = Cama::where('IdEstadoCama', 1)->with('servicioUbicacionActual')
            ->get();
        //sort by servicio name
        $camas = $camas->sortBy(function ($cama) {
            return $cama->servicioUbicacionActual->Nombre;
        });
        return response()->json(CamaDisponibleResource::collection($camas));
    }
}
