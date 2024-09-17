<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\CajaTurno;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\CajaTurnoRequest;
use Modules\Common\Http\Resources\CajaTurnoResource;

class CajaTurnoController extends Controller
{


    public function index(Request $request)
    {
        $data = CajaTurno::query()
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->orderBy('IdTurno')
            ->paginate($request->itemsPerPage?? 10);

        return CajaTurnoResource::collection($data);
    }


    public function store(CajaTurnoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();

        try {
            // Crear el nuevo registro con el ID especificado manualmente
            $CajaTurno = CajaTurno::create($request->only('IdTurno', 'Descripcion'));

            DB::connection('sigh')->commit();
            return new CajaTurnoResource($CajaTurno);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(CajaTurnoRequest $request, CajaTurno $cajaturno)
    {
        DB::connection('sigh')->beginTransaction();
        try{
            $cajaturno->saveData($request);
            DB::connection('sigh')->commit();
            return new CajaTurnoResource($cajaturno);
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(),500);
        }
    }


    public function show(CajaTurno $cajaturno)
    {
        return new CajaTurnoResource($cajaturno);
    }


    public function destroy($id)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $cajaturno = CajaTurno::findOrFail($id);
            // return response()->json(['deleted' => $deleted]);
            $cajaturno->delete();
            DB::connection('sigh')->commit();
            return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
        } catch (\Exception $e) {
            // Revierte la transacción en caso de error
            DB::connection('sigh')->rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
