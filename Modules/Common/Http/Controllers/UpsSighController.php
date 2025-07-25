<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

use Modules\Common\Models\UpsSigh;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\UpsSighRequest;
use Modules\Common\Http\Resources\UpsSighResource;

class UpsSighController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $query = UpsSigh::query();

        // Si viene Denominacion y NO viene CodigoSuSalud
        if ($request->has('Denominacion') && !$request->has('CodigoSuSalud')) {
            $query->where('Denominacion', 'like', '%' . $request->Denominacion . '%');
        }

        // Si viene CodigoSuSalud y NO viene Denominacion
        if ($request->has('CodigoSuSalud') && !$request->has('Denominacion')) {
            $query->where('CodigoSuSalud', $request->CodigoSuSalud);
        }

        $data = $query->orderBy('IdUps')
            ->paginate($request->itemsPerPage ?? 10);

        return UpsSighResource::collection($data);
    }



    public function store(UpsSighRequest $request)
    {
        DB::beginTransaction();
        try {
            $upsigh = (new UpsSigh())->saveData($request);

            DB::commit();
            return new UpsSighResource($upsigh);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(UpsSighRequest $request, UpsSigh $upsigh)
    {
        DB::beginTransaction();
        try{
            $upsigh->saveData($request);
            DB::commit();
            return new UpsSighResource($upsigh);
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json($e->getMessage(),500);
        }
    }

    public function show(UpsSigh $upsigh)
    {
        return new UpsSighResource($upsigh);
    }

    public function destroy($id)
    {
        try {
            // Buscar el registro por ID
            $deleted = UpsSigh::where('IdUps', $id)->delete();

            if ($deleted) {
                return response()->json(['message' => 'Registro eliminado con éxito.'], 200);
            } else {
                return response()->json(['error' => 'Registro no encontrado o no se pudo eliminar.'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
