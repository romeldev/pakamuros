<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\SIGH\Models\Facturacion\PuntoCarga;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\PuntoCargaRequest;
use Modules\Common\Http\Resources\PuntoCargaResource;

class PuntoCargaController extends Controller
{

    public function index(Request $request)
    {   
        $data  = PuntoCarga::with(['servicioP:IdServicio,Nombre,IdEspecialidad',
                                    'servicioP.especialidades',
                                    'ups:IdUps,Denominacion'])
                                ->when($request->IdPuntoCarga, function($q, $value){
                                    $q->where("IdPuntoCarga", "like", "%{$value}%");
                                })
                                ->when($request->Descripcion, function($q, $value){
                                    $q->where("Descripcion", "like", "%{$value}%");
                                })
                                ->when($request->IdUPS, function($q, $value){
                                    $q->where("IdUPS", "=", $value);
                                })
                                ->when($request->idServicio, function($q, $value){
                                    $q->where("IdServicio", "=", $value);
                                })
                                ->orderBy('IdPuntoCarga')
                                ->paginate($request->itemsPerPage);
        return PuntoCargaResource::collection($data);
    }

    public function store(PuntoCargaRequest $request)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            $data= (new PuntoCarga())->saveData($request);
            DB::connection('sigh')->commit();
            return new PuntoCargaResource($data);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e, 500);
        }
       
    }

    public function update(PuntoCargaRequest $request, PuntoCarga $puntoCarga)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            $puntoCarga->saveData($request);
            DB::connection('sigh')->commit();
            return new PuntoCargaResource($puntoCarga);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    
    public function destroy(PuntoCarga $puntoCarga)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $puntoCarga->delete();
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
