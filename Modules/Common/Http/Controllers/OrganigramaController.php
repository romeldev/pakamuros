<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\Organigrama;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\Seguridad\OrganigramaRequest;
use Modules\Common\Http\Resources\Seguridad\OrganigramaResource;

class OrganigramaController extends Controller
{
    public function index(Request $request)
    {
        $data = Organigrama::with('tipoArea')
            ->when($request->Nombre, function ($query, $value) {
                return $query->where('Nombre', 'like', "%$value%");
            })
            ->select('Organigrama.*')
            ->join('TipoArea', 'Organigrama.IdTipoArea', '=', 'TipoArea.IdTipoArea') // Relación explícita para ordenar
            ->orderBy('TipoArea.Nivel')
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage?? 10);

        return OrganigramaResource::collection($data);
    }


    public function store(OrganigramaRequest $request)
    {
        DB::connection('sigh')->beginTransaction();

        try {
            // Crear el nuevo registro con el ID especificado manualmente
            $organigrama = (new Organigrama())->saveData($request);

            DB::connection('sigh')->commit();
            return new OrganigramaResource($organigrama);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(OrganigramaRequest $request, Organigrama $organigrama)
    {
        DB::connection('sigh')->beginTransaction();
        try{
            $organigrama->saveData($request);
            DB::connection('sigh')->commit();
            return new OrganigramaResource($organigrama);
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(),500);
        }
    }

    public function show(Organigrama $organigrama)
    {
        return new OrganigramaResource($organigrama);
    }

    public function destroy($id)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $organigrama = Organigrama::findOrFail($id);
            // return response()->json(['deleted' => $deleted]);
            $organigrama->delete();
            DB::connection('sigh')->commit();
            return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
        } catch (\Exception $e) {
            // Revierte la transacción en caso de error
            DB::connection('sigh')->rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
