<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\TipoCama;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\TipoCamaRequest;
use Modules\Common\Http\Resources\TipoCamaResource;

class TipoCamaController extends Controller
{
    public function index(Request $request)
    {
        $data = TipoCama::query()
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->orderBy('IdTipoCama', 'desc')
            ->paginate($request->itemsPerPage?? 10);

        return TipoCamaResource::collection($data);
    }


    public function store(TipoCamaRequest $request)
    {
        DB::connection('sigh')->beginTransaction();

        try {
            // Crear el nuevo registro con el ID especificado manualmente
            $tipocama = (new TipoCama())->saveData($request);

            DB::connection('sigh')->commit();
            return new TipoCamaResource($tipocama);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(TipoCamaRequest $request, TipoCama $tipocama)
    {
        DB::connection('sigh')->beginTransaction();
        try{
            $tipocama->saveData($request);
            DB::connection('sigh')->commit();
            return new TipoCamaResource($tipocama);
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(),500);
        }
    }

    public function show(TipoCama $tipocama)
    {
        return new TipoCamaResource($tipocama);
    }

    public function destroy(TipoCama $tipocama)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $tipocama->deleteData();
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
