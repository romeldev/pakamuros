<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Models\HisColegios;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\HisColegioRequest;
use Modules\Common\Http\Resources\HisColegiosResource;


class HisColegiosController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $data = HisColegios::query()
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->orderBy('IdColegio') 
            ->paginate($request->itemsPerPage?? 10);

        return HisColegiosResource::collection($data);
    }

    

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(HisColegioRequest $request)
    {
        DB::beginTransaction();
        try {
            $hiscolegio = (new HisColegios())->saveData($request);

            DB::commit();
            return new HisColegiosResource($hiscolegio);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show(HisColegios $hiscolegio)
    {
        return new HisColegiosResource($hiscolegio);
    }



    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(HisColegioRequest $request, HisColegios $hiscolegio)
    {
        DB::beginTransaction();
        try{
            $hiscolegio->saveData($request);
            DB::commit();
            return new HiscolegiosResource($hiscolegio);
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json($e->getMessage(),500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        try {
            // Buscar el registro por ID
            $deleted = HisColegios::where('IdColegio', $id)->delete();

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
