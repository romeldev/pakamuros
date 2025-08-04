<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Models\UpsSalud;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\UpsSaludRequest;
use Modules\Common\Http\Resources\UpsSaludResource;

class UpsSaludController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $query = UpsSalud::query();

        //Si viene Denominacion - buscar por Denominacion

        //Si viene CodigoSuSalud - buscar por CodigoSuSalud


        // Si viene Denominacion y NO viene IdServicioCatalogo
        if ($request->has('Denominacion') && !$request->has('CodigoSuSalud')) {
            $query->where('Denominacion', 'like', '%' . $request->Denominacion . '%');
        }

        // Si viene IdServicioCatalogo y NO viene Denominacion
        if ($request->has('CodigoSuSalud') && !$request->has('Denominacion')) {
            $query->where('CodigoSuSalud', $request->CodigoSuSalud);
        }

        $data = $query->orderBy('IdServicioCatalogo')
            ->paginate($request->itemsPerPage ?? 10);

        return UpsSaludResource::collection($data);
    }



    public function store(UpsSaludRequest $request)
    {
        DB::beginTransaction();
        try {
            $upssalud = (new UpsSalud())->saveData($request);

            DB::commit();
            return new UpsSaludResource($upssalud);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(UpsSaludRequest $request, UpsSalud $upssalud)
    {
        DB::beginTransaction();
        try{
            $upssalud->saveData($request);
            DB::commit();
            return new UpsSaludResource($upssalud);
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json($e->getMessage(),500);
        }
    }

    public function show(UpsSalud $upssalud)
    {
        return new UpsSaludResource($upssalud);
    }

    public function destroy($id)
    {
        try {
            // Buscar el registro por ID
            $deleted = UpsSalud::where('IdServicioCatalogo', $id)->delete();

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
