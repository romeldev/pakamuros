<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\CondicionTrabajo;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\GestionCamaRequest;
// use Modules\Common\Http\Requests\CondicionTrabajoRequest;
// use Modules\Common\Http\Resources\CondicionTrabajoResource;
use Modules\Common\Http\Resources\GestionCamaResource;
use Modules\Common\Models\GestionCama;
use Modules\Hospitalizacion\Entities\Cama;

class GestionCamasController extends Controller
{
    public function index(Request $request)
    {
        $data = GestionCama::query()
            ->when($request->Codigo, function ($query, $value) {
                return $query->where('Codigo', 'like', "%$value%");
            })
            // ->when($request->Estado == true, function ($query) {
            //     return $query->where('Estado', true); // Filtra solo activos
            // })
            ->orderBy('IdPaciente', 'desc') //kldfjkldfkldf
            ->paginate($request->itemsPerPage?? 10);

        return GestionCamaResource::collection($data);
    }


    public function store(GestionCamaRequest $request)
    {
        DB::beginTransaction();
        try {
            $gestioncama = (new GestionCama())->saveData($request);
            // return new CondicionTrabajoResource($gestioncama);
            DB::commit();
            return new GestionCamaResource($gestioncama);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(GestionCamaRequest $request, GestionCama $gestioncama)
    {
        DB::beginTransaction();
        try{
            $gestioncama->saveData($request);
            DB::commit();
            return new GestionCamaResource($gestioncama);
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json($e->getMessage(),500);
        }
    }


    public function show(Cama $gestioncama)
    {
        return new GestionCamaResource($gestioncama);
    }


    public function destroy(Request $request, GestionCama $gestioncama)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $gestioncama->deleteData($request);
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

}
