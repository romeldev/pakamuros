<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\TiposOrden;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\TiposOrdenRequest;
use Modules\Common\Http\Resources\TiposOrdenResource;

class TiposOrdenController extends Controller
{


    public function index(Request $request)
    {
        $data = TiposOrden::query()
            ->when($request->descripcion, function ($query, $value) {
                return $query->where('descripcion', 'like', "%$value%");
            })
            ->orderBy('id')
            ->paginate($request->itemsPerPage?? 10);

        return TiposOrdenResource::collection($data);
    }


    public function store(TiposOrdenRequest $request)
    {
        DB::beginTransaction();
        try {
            // Crea un nuevo modelo y guarda los datos
            $TiposOrden = new TiposOrden();
            $TiposOrden->saveData($request->descripcion);

            DB::commit();
            return new TiposOrdenResource($TiposOrden);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function update(Request $request, $id)
    {
        // Encuentra el registro por su ID
        $TiposOrden = TiposOrden::find($id);

        if (!$TiposOrden) {
            return response()->json(['error' => 'Registro no encontrado.'], 404);
        }

        // Actualiza los campos con los datos del request
        $TiposOrden->descripcion = $request->input('descripcion');

        // Guarda los cambios en la base de datos
        $TiposOrden->save();

        // Retorna una respuesta exitosa
        return response()->json(['message' => 'Registro actualizado con éxito.', 'data' => $TiposOrden], 200);
    }

    public function show(TiposOrden $TiposOrden)
    {
        return new TiposOrdenResource($TiposOrden);
    }


    public function destroy($id)
    {
        try {
            // Buscar el registro por ID
            $deleted = TiposOrden::where('id', $id)->delete();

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
